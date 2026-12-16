<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MyTasksFilterRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can make this request.
     */
    public function authorize(): bool
    {
        // The auth middleware already protects this route.
        return true;
    }

    /**
     * Define validation rules for the global task filters.
     */
    public function rules(): array
    {
        return [
            // Validate the task title search.
            'search' => ['nullable', 'string', 'max:255'],

            // Validate the task status.
            'status' => ['nullable', 'in:todo,in_progress,done'],

            // Validate the task priority.
            'priority' => ['nullable', 'in:low,medium,high'],
        ];
    }

    /**
     * Define custom validation error messages.
     */
    public function messages(): array
    {
        return [
            'search.string' => 'The search term must be valid text.',
            'search.max' => 'The search term may not exceed 255 characters.',
            'status.in' => 'The selected task status is invalid.',
            'priority.in' => 'The selected task priority is invalid.',
        ];
    }
}
