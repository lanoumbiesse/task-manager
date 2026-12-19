<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectUpdateRequest extends FormRequest
{
    /**
    * Determine whether the user is authorized to update a project.
    */
    public function authorize(): bool
   {
    if ($this->user()->cannot('update', $this->route('project'))) {
        abort(403, 'You are not authorized to update this project.');
        return false;
    }
      // Only the project owner can update the project.
      return $this->user()->can('update', $this->route('project'));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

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
