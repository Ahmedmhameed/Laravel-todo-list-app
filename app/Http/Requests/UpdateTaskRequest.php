<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\Concerns\ValidatesTaskRelations;
use App\Models\Task;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{
    use ValidatesTaskRelations;

    public function authorize(): bool
    {
        $task = $this->route('task');

        return $task instanceof Task && (bool) $this->user()?->can('updateProgress', $task);
    }

    /**
     * A save from a workspace keeps its errors apart, so that page shows them in the edit dialog
     * (G51).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('from_project')) {
            $this->errorBag = 'taskUpdate';
        }
    }

    /**
     * G47: a refused save says that nothing changed, the assignees included.
     */
    protected function failedValidation(ValidatorContract $validator): void
    {
        if (! $this->expectsJson()) {
            $this->session()->flash('error', self::notSaved($validator->errors()->first()));
            $this->session()->flash('edit_task_id', $this->route('task')->id);
        }

        parent::failedValidation($validator);
    }

    public static function notSaved(string $reason): string
    {
        return "The task was not saved, so its assignees are unchanged. {$reason}";
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'required', Rule::in(array_map(fn (TaskStatus $s): string => $s->value, TaskStatus::cases()))],
            'priority' => ['sometimes', 'required', Rule::in(array_map(fn (TaskPriority $p): string => $p->value, TaskPriority::cases()))],
            'progress_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'estimated_hours' => ['nullable', 'integer', 'min:0'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'parent_task_id' => ['nullable', 'exists:tasks,id'],
            'label_ids' => ['nullable', 'array'],
            'label_ids.*' => ['nullable', 'integer'],
            'assignee_ids' => ['nullable', 'array'],
            'assignee_ids.*' => ['exists:users,id'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->validateTaskRelations($validator, $this->route('task')),
        ];
    }
}
