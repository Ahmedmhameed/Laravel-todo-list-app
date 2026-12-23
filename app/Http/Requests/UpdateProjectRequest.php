<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $project instanceof Project && (bool) $this->user()?->can('update', $project);
    }

    /**
     * A save from the workspace keeps its errors apart, so that page shows them in this dialog
     * and no other (G51).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('from_project')) {
            $this->errorBag = 'projectUpdate';
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'team_id' => ['sometimes', 'required', 'exists:teams,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:32'],
            'icon' => ['nullable', 'string', 'max:64'],
            'status' => ['sometimes', 'in:planning,active,on_hold,completed'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * Moving a project into another team needs the right to create projects there.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $project = $this->route('project');

                if (! $this->filled('team_id')
                    || $validator->errors()->has('team_id')
                    || (int) $this->input('team_id') === $project->team_id) {
                    return;
                }

                $team = Team::query()->find($this->input('team_id'));

                if ($team === null || $this->user()->cannot('createProject', $team)) {
                    $validator->errors()->add('team_id', 'You cannot move this project into that team.');
                }
            },
        ];
    }
}
