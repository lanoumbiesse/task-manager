<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TagStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        // All authenticated users can create tags.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            // Tag names must be unique across the application.
            'name' => ['required', 'string', 'max:150', 'unique:tags,name'],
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
