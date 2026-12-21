<?php

namespace App\Services;

/**
 * What deleting an account permanently removes, for the counted confirmation (Q23).
 * The counts include every task and subtask, trashed ones too.
 */
final readonly class AccountDeletionImpact
{
    /**
     * @param  list<string>  $independentTaskTitles  titles of the independent tasks that go, subtasks not listed
     * @param  list<array{id: int, name: string, impact: DeletionImpact}>  $soloTeams  teams the user owns alone, deleted with the account (G3)
     */
    public function __construct(
        public DeletionImpact $independent,
        public array $independentTaskTitles,
        public array $soloTeams = [],
    ) {}

    /**
     * The values the confirmation must send back.
     *
     * @return array{independent: array{tasks: int, subtasks: int}, teams: array<int, array{tasks: int, subtasks: int}>}
     */
    public function asConfirmation(): array
    {
        return [
            'independent' => $this->independent->asConfirmation(),
            'teams' => collect($this->soloTeams)
                ->mapWithKeys(fn (array $team): array => [$team['id'] => $team['impact']->asConfirmation()])
                ->all(),
        ];
    }

    /**
     * The confirmation for one solo team, in the shape TeamService::delete() expects.
     *
     * @return array{tasks: int, subtasks: int}
     */
    public function confirmationForTeam(int $teamId): array
    {
        return $this->asConfirmation()['teams'][$teamId];
    }

    /**
     * True only when every count is present and equal to the real one.
     *
     * @param  array<string, mixed>  $confirmation
     */
    public function matches(array $confirmation): bool
    {
        $independent = $confirmation['independent'] ?? null;
        $teams = $confirmation['teams'] ?? [];

        if (! is_array($independent) || ! $this->independent->matches($independent) || ! is_array($teams)) {
            return false;
        }

        $expected = collect($this->soloTeams)->keyBy('id');

        if (collect($teams)->keys()->map(fn ($id): string => (string) $id)->sort()->values()->all()
            !== $expected->keys()->map(fn ($id): string => (string) $id)->sort()->values()->all()) {
            return false;
        }

        return $expected->every(fn (array $team): bool => is_array($teams[$team['id']] ?? null) && $team['impact']->matches($teams[$team['id']]));
    }

    /**
     * Text for the confirmation dialog and for the error shown after a wrong count.
     */
    public function message(): string
    {
        $teams = collect($this->soloTeams)->map(fn (array $team): string => sprintf(
            ' It also deletes the team "%s", which only you belong to, with %d %s and %d %s, including %d in the trash.',
            $team['name'],
            $team['impact']->tasks,
            $team['impact']->tasks === 1 ? 'task' : 'tasks',
            $team['impact']->subtasks,
            $team['impact']->subtasks === 1 ? 'subtask' : 'subtasks',
            $team['impact']->trashed,
        ))->implode('');

        return sprintf(
            'Deleting your account permanently removes your %d independent %s and %d %s, including %d in the trash (trashed tasks and subtasks are counted): %s.%s This cannot be undone.',
            $this->independent->tasks,
            $this->independent->tasks === 1 ? 'task' : 'tasks',
            $this->independent->subtasks,
            $this->independent->subtasks === 1 ? 'subtask' : 'subtasks',
            $this->independent->trashed,
            $this->independentTaskTitles === [] ? 'nothing else is deleted' : implode(', ', $this->independentTaskTitles),
            $teams,
        );
    }

    /**
     * @return array{independent: array<string, mixed>, independent_task_titles: list<string>, teams: list<array{id: int, name: string, tasks: int, subtasks: int, trashed: int, total: int, includes_trashed: bool}>}
     */
    public function toArray(): array
    {
        return [
            'independent' => $this->independent->toArray(),
            'independent_task_titles' => $this->independentTaskTitles,
            'teams' => collect($this->soloTeams)
                ->map(fn (array $team): array => ['id' => $team['id'], 'name' => $team['name']] + $team['impact']->toArray())
                ->all(),
        ];
    }
}
