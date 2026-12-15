<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectStoreRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can make this request.
     */
    public function authorize(): bool
    {
        // Only authenticated users can create projects.
        return true;
    }

    /**
     * Get the validation rules for creating a project.
     */
    public function rules(): array
    {
        return [
            // Project name is mandatory and limited to 150 characters.
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            // Project description is optional.
            'description' => [
                'nullable',
                'string',
            ],

            // Deadline is optional but cannot be in the past.
            'deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a project name.',
            'name.max' => 'The project name cannot exceed 150 characters.',
            'deadline.date' => 'Please enter a valid deadline.',
            'deadline.after_or_equal' => 'The deadline cannot be earlier than today.',
        ];
    }
}
