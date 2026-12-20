<?php

namespace App\Http\Requests;

use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        $team = $this->route('team');

        return $team instanceof Team && (bool) $this->user()?->can('update', $team);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('teams', 'slug')->ignore($this->route('team'))],
            'description' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string', 'max:512'],
            'color' => ['nullable', 'string', 'max:32'],
            'is_personal' => ['nullable', 'boolean'],
        ];
    }
}
