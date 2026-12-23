<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesTargetFirst;
use App\Models\Team;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreProjectRequest extends FormRequest
{
    use AuthorizesTargetFirst;

    public function authorize(): Response|bool
    {
        return $this->authorizeTarget(Team::class, $this->input('team_id'),
            fn (Team $team): Response => Gate::inspect('createProject', $team));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'team_id' => ['required', 'exists:teams,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:32'],
            'icon' => ['nullable', 'string', 'max:64'],
            'status' => ['sometimes', 'in:planning,active,on_hold,completed'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'team_id.required' => 'Choose a team for the project.',
            'team_id.exists' => 'Choose a team for the project.',
        ];
    }
}
