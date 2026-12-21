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
     */
    public function __construct(
        public DeletionImpact $independent,
        public array $independentTaskTitles,
    ) {}

    /**
     * The values the confirmation must send back.
     *
     * @return array{independent: array{tasks: int, subtasks: int}}
     */
    public function asConfirmation(): array
    {
        return ['independent' => $this->independent->asConfirmation()];
    }

    /**
     * True only when every count is present and equal to the real one.
     *
     * @param  array<string, mixed>  $confirmation
     */
    public function matches(array $confirmation): bool
    {
        $independent = $confirmation['independent'] ?? null;

        return is_array($independent) && $this->independent->matches($independent);
    }

    /**
     * Text for the confirmation dialog and for the error shown after a wrong count.
     */
    public function message(): string
    {
        return sprintf(
            'Deleting your account permanently removes your %d independent %s and %d %s, including %d in the trash (trashed tasks and subtasks are counted): %s. This cannot be undone.',
            $this->independent->tasks,
            $this->independent->tasks === 1 ? 'task' : 'tasks',
            $this->independent->subtasks,
            $this->independent->subtasks === 1 ? 'subtask' : 'subtasks',
            $this->independent->trashed,
            $this->independentTaskTitles === [] ? 'nothing else is deleted' : implode(', ', $this->independentTaskTitles),
        );
    }

    /**
     * @return array{independent: array<string, mixed>, independent_task_titles: list<string>}
     */
    public function toArray(): array
    {
        return [
            'independent' => $this->independent->toArray(),
            'independent_task_titles' => $this->independentTaskTitles,
        ];
    }
}
