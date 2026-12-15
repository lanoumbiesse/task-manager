<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        // All authenticated users can update tags.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // Retrieve the tag being updated from route model binding.
        $tag = $this->route('tag');

        return [
            // Ignore the current tag when checking name uniqueness.
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'name')->ignore($tag),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a tag name.',
            'name.unique' => 'This tag already exists.',
            'name.max' => 'The tag name cannot exceed 255 characters.',
        ];
    }
}
