<?php

namespace App\Services;

use App\Exceptions\AccountDeletionBlockedException;
use App\Exceptions\UnconfirmedAccountDeletionException;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UserService
{
    public function __construct(
        private readonly TeamService $teams,
        private readonly TaskService $tasks,
    ) {}

    /**
     * Save the user's name and email (Q25). A different email resets the verification and
     * sends exactly one verification notification, so the `verified` middleware keeps the
     * user out until they confirm the new address. The same email keeps the verification.
     * Used by the settings form and the Fortify profile action.
     */
    public function updateProfile(User $user, string $name, string $email): void
    {
        $emailChanged = $email !== $user->email;

        $user->forceFill(['name' => $name, 'email' => $email]);

        if ($emailChanged) {
            $user->forceFill(['email_verified_at' => null]);
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }
    }

    /**
     * What deleting the account removes, to show in the confirmation.
     */
    public function deletionImpact(User $user): AccountDeletionImpact
    {
        $soloTeams = $this->teamsOf($user)
            ->filter(fn (Team $team): bool => $this->teams->isSoleOwnerAlone($team, $user))
            ->map(fn (Team $team): array => ['id' => $team->id, 'name' => $team->name, 'impact' => $this->teams->deletionImpact($team)])
            ->values()
            ->all();

        return new AccountDeletionImpact(
            independent: $this->tasks->deletionImpactForIndependentTasksOf($user),
            independentTaskTitles: $this->tasks->independentTasksOf($user)
                ->whereNull('parent_task_id')
                ->pluck('title')
                ->values()
                ->all(),
            soloTeams: $soloTeams,
        );
    }

    /**
     * Delete the account (Q23). In one transaction, nothing changes if anything fails:
     *
     * - blocked while the user is the only owner of a team that has other members,
     * - refused unless the exact counts of deletionImpact() are confirmed,
     * - their independent tasks and those tasks' subtasks are deleted,
     * - a team they own alone is archived and hard deleted through TeamService::delete,
     *   with its own counts in the confirmation (G3),
     * - they leave every other team, archived ones included, and the recorded owner of
     *   teams they co-own passes to another owner,
     * - tasks and projects they created inside team projects go to the team owner,
     * - their assignments are removed everywhere, the tasks stay,
     * - comments and log entries stay without an author, team events and invitations go
     *   to the team owner, personal events and watchers are deleted with the user (G9).
     *
     * The database refuses the final delete while a task or team still points at the user.
     *
     * @param  array<string, mixed>  $confirmation  as returned by AccountDeletionImpact::asConfirmation()
     *
     * @throws AccountDeletionBlockedException
     * @throws UnconfirmedAccountDeletionException
     */
    public function deleteAccount(User $user, array $confirmation): void
    {
        $avatar = DB::transaction(function () use ($user, $confirmation): ?string {
            $avatar = User::query()->whereKey($user->id)->lockForUpdate()->first()?->avatar_path;

            $teams = $this->teamsOf($user, lock: true);

            $blocking = $teams->filter(fn (Team $team): bool => $this->teams->isSoleOwnerWithOtherMembers($team, $user));

            if ($blocking->isNotEmpty()) {
                throw new AccountDeletionBlockedException($blocking->pluck('name')->values()->all());
            }

            $impact = $this->deletionImpact($user);

            if (! $impact->matches($confirmation)) {
                throw new UnconfirmedAccountDeletionException($impact);
            }

            $this->tasks->purgeIndependentTasksOf($user);

            $soloTeams = $teams->filter(fn (Team $team): bool => $this->teams->isSoleOwnerAlone($team, $user));

            foreach ($soloTeams as $team) {
                $this->teams->archive($team);
                $this->teams->delete($team, $impact->confirmationForTeam($team->id));
            }

            foreach ($teams->diff($soloTeams) as $team) {
                $this->teams->detachForAccountDeletion($team, $user);
            }

            DB::table('task_assignments')->where('user_id', $user->id)->delete();

            $this->reassignToTeamOwners($user);

            $user->notifications()->delete();
            $user->delete();

            return $avatar;
        });

        // Only once the account is gone: a refused deletion keeps the file.
        $this->deleteAvatarFile($avatar);
    }

    /**
     * Store a new avatar and delete the one it replaces (G35).
     */
    public function replaceAvatar(User $user, UploadedFile $file): void
    {
        $path = $file->store('avatars', 'public');

        if ($path === false) {
            throw new RuntimeException('The avatar could not be stored.');
        }

        $old = $user->avatar_path;
        $user->forceFill(['avatar_path' => $path])->save();
        $this->deleteAvatarFile($old);
    }

    public function removeAvatar(User $user): void
    {
        $old = $user->avatar_path;
        $user->forceFill(['avatar_path' => null])->save();
        $this->deleteAvatarFile($old);
    }

    private function deleteAvatarFile(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * @return Collection<int, Team>
     */
    private function teamsOf(User $user, bool $lock = false): Collection
    {
        return Team::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('memberships', fn ($query) => $query->where('user_id', $user->id))
            ->orderBy('id')
            ->when($lock, fn ($query) => $query->lockForUpdate())
            ->get();
    }

    /**
     * Tasks (trashed ones too), projects, team events and invitations the user created go
     * to the team's recorded owner (G9), who then watches the tasks (G24). Pending invitations stay pending. Personal events,
     * comments and activity log entries are not handled here: the first go with the user,
     * the others keep a NULL author through their foreign key. Assignments made by the user stay, credited to the task's
     * creator.
     */
    private function reassignToTeamOwners(User $user): void
    {
        $handedOver = DB::table('tasks')->where('user_id', $user->id)->whereNotNull('project_id')->pluck('id');

        DB::table('tasks')
            ->where('user_id', $user->id)
            ->whereNotNull('project_id')
            ->update(['user_id' => DB::raw('(select teams.owner_id from projects inner join teams on teams.id = projects.team_id where projects.id = tasks.project_id)')]);

        $this->watchForNewCreators($handedOver);

        DB::table('projects')
            ->where('created_by', $user->id)
            ->update(['created_by' => DB::raw('(select teams.owner_id from teams where teams.id = projects.team_id)')]);

        DB::table('events')
            ->where('created_by', $user->id)
            ->whereNotNull('team_id')
            ->update(['created_by' => DB::raw('(select teams.owner_id from teams where teams.id = events.team_id)')]);

        DB::table('invitations')
            ->where('invited_by', $user->id)
            ->update(['invited_by' => DB::raw('(select teams.owner_id from teams where teams.id = invitations.team_id)')]);

        DB::table('task_assignments')
            ->where('assigned_by', $user->id)
            ->update(['assigned_by' => DB::raw('(select tasks.user_id from tasks where tasks.id = task_assignments.task_id)')]);
    }

    /**
     * G24: whoever a task is handed to watches it, trashed tasks included.
     *
     * @param  \Illuminate\Support\Collection<int, int>  $taskIds
     */
    private function watchForNewCreators(\Illuminate\Support\Collection $taskIds): void
    {
        $now = now();

        foreach ($taskIds->chunk(500) as $ids) {
            DB::table('task_watchers')->insertOrIgnoreUsing(
                ['task_id', 'user_id', 'created_at', 'updated_at'],
                DB::table('tasks')->whereIn('id', $ids->all())->select('id', 'user_id')->selectRaw('?, ?', [$now, $now]),
            );
        }
    }
}
