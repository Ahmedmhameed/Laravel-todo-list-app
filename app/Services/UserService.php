<?php

namespace App\Services;

use App\Exceptions\AccountDeletionBlockedException;
use App\Exceptions\UnconfirmedAccountDeletionException;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(
        private readonly TeamService $teams,
        private readonly TaskService $tasks,
    ) {}

    /**
     * What deleting the account removes, to show in the confirmation.
     */
    public function deletionImpact(User $user): AccountDeletionImpact
    {
        return new AccountDeletionImpact(
            independent: $this->tasks->deletionImpactForIndependentTasksOf($user),
            independentTaskTitles: $this->tasks->independentTasksOf($user)
                ->whereNull('parent_task_id')
                ->pluck('title')
                ->values()
                ->all(),
        );
    }

    /**
     * Delete the account (Q23). In one transaction, nothing changes if anything fails:
     *
     * - blocked while the user is the only owner of a team that has other members,
     * - refused unless the exact counts of deletionImpact() are confirmed,
     * - their independent tasks and those tasks' subtasks are deleted,
     * - they leave every other team, archived ones included, and the recorded owner of
     *   teams they co-own passes to another owner,
     * - tasks and projects they created inside team projects go to the team owner,
     * - their assignments are removed everywhere, the tasks stay.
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
        DB::transaction(function () use ($user, $confirmation): void {
            User::query()->whereKey($user->id)->lockForUpdate()->first();

            $teams = $this->teamsOf($user);

            $blocking = $teams->filter(fn (Team $team): bool => $this->teams->isSoleOwnerWithOtherMembers($team, $user));

            if ($blocking->isNotEmpty()) {
                throw new AccountDeletionBlockedException($blocking->pluck('name')->values()->all());
            }

            $impact = $this->deletionImpact($user);

            if (! $impact->matches($confirmation)) {
                throw new UnconfirmedAccountDeletionException($impact);
            }

            $this->tasks->purgeIndependentTasksOf($user);

            foreach ($teams as $team) {
                $this->teams->detachForAccountDeletion($team, $user);
            }

            DB::table('task_assignments')->where('user_id', $user->id)->delete();

            $this->reassignToTeamOwners($user);

            $user->notifications()->delete();
            $user->delete();
        });
    }

    /**
     * @return Collection<int, Team>
     */
    private function teamsOf(User $user): Collection
    {
        return Team::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('memberships', fn ($query) => $query->where('user_id', $user->id))
            ->orderBy('id')
            ->lockForUpdate()
            ->get();
    }

    /**
     * Tasks (trashed ones too) and projects the user created inside a team go to the
     * team's recorded owner. Assignments made by the user stay, credited to the task's
     * creator.
     */
    private function reassignToTeamOwners(User $user): void
    {
        DB::table('tasks')
            ->where('user_id', $user->id)
            ->whereNotNull('project_id')
            ->update(['user_id' => DB::raw('(select teams.owner_id from projects inner join teams on teams.id = projects.team_id where projects.id = tasks.project_id)')]);

        DB::table('projects')
            ->where('created_by', $user->id)
            ->update(['created_by' => DB::raw('(select teams.owner_id from teams where teams.id = projects.team_id)')]);

        DB::table('task_assignments')
            ->where('assigned_by', $user->id)
            ->update(['assigned_by' => DB::raw('(select tasks.user_id from tasks where tasks.id = task_assignments.task_id)')]);
    }
}
