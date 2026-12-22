<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * G35: JPG, PNG or WebP by content, at most 2 MB. Everyone uploads only their own, so there is
 * nothing to authorize beyond being signed in.
 */
class AvatarRequest extends FormRequest
{
    protected $errorBag = 'avatar';

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return ['avatar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'avatar.required' => 'Choose an image first.',
            'avatar.mimes' => 'The avatar must be a JPG, PNG or WebP image.',
            'avatar.max' => 'The avatar must be 2 MB or smaller.',
            'avatar.uploaded' => 'The image did not upload. It must be 2 MB or smaller.',
        ];
    }
}
