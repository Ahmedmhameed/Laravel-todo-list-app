<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:teams,slug'],
            'description' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string', 'max:512'],
            'color' => ['nullable', 'string', 'max:32'],
            'is_personal' => ['nullable', 'boolean'],
        ];
    }
}
