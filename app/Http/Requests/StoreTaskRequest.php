<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\Concerns\ValidatesTaskRelations;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreTaskRequest extends FormRequest
{
    use ValidatesTaskRelations;

    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * An empty Progress field means 0, never NULL.
     */
    protected function prepareForValidation(): void
    {
        $progress = $this->input('progress_percentage');

        $this->merge(['progress_percentage' => $progress === null || $progress === '' ? 0 : $progress]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(array_map(fn (TaskStatus $s): string => $s->value, TaskStatus::cases()))],
            'priority' => ['required', Rule::in(array_map(fn (TaskPriority $p): string => $p->value, TaskPriority::cases()))],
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
            fn (Validator $validator) => $this->validateTaskRelations($validator, null),
        ];
    }
}
