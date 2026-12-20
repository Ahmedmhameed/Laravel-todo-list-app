<?php

namespace App\Services;

/**
 * What a hard delete would remove, for the counted confirmation (Q24). The counts
 * include every task and subtask the delete removes, trashed ones too.
 */
final readonly class DeletionImpact
{
    public function __construct(
        public int $tasks,
        public int $subtasks,
        public int $trashed,
    ) {}

    public function total(): int
    {
        return $this->tasks + $this->subtasks;
    }

    /**
     * The values the confirmation must send back.
     *
     * @return array{tasks: int, subtasks: int}
     */
    public function asConfirmation(): array
    {
        return ['tasks' => $this->tasks, 'subtasks' => $this->subtasks];
    }

    /**
     * True only when both counts are present and equal to the real ones.
     *
     * @param  array<string, mixed>  $confirmation
     */
    public function matches(array $confirmation): bool
    {
        foreach (['tasks', 'subtasks'] as $key) {
            $given = filter_var($confirmation[$key] ?? null, FILTER_VALIDATE_INT);

            if ($given === false || $given !== $this->{$key}) {
                return false;
            }
        }

        return true;
    }

    /**
     * Text for the confirmation dialog and for the error shown after a wrong count.
     */
    public function message(string $kind, string $name): string
    {
        return sprintf(
            'Deleting the %s "%s" permanently removes %d %s and %d %s, including %d in the trash (trashed tasks and subtasks are counted). This cannot be undone.',
            $kind,
            $name,
            $this->tasks,
            $this->tasks === 1 ? 'task' : 'tasks',
            $this->subtasks,
            $this->subtasks === 1 ? 'subtask' : 'subtasks',
            $this->trashed,
        );
    }

    /**
     * @return array{tasks: int, subtasks: int, trashed: int, total: int, includes_trashed: bool}
     */
    public function toArray(): array
    {
        return [
            'tasks' => $this->tasks,
            'subtasks' => $this->subtasks,
            'trashed' => $this->trashed,
            'total' => $this->total(),
            'includes_trashed' => true,
        ];
    }
}
