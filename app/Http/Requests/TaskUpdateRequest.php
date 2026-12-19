<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to update a task.
     */
   public function authorize(): bool
   {
    // Only the project owner can update the task.
        if ($this->user()->cannot('update', $this->route('task'))) {
            abort(403, 'You are not authorized to update this task.');
            return false;
        }
    return $this->user()->can('update', $this->route('task'));
  }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:150'],
        'description' => ['nullable', 'string'],
        'status' => ['required', 'in:todo,in_progress,done'],
        'priority' => ['required', 'in:low,medium,high'],
        'due_date' => ['nullable', 'date','after_or_equal:today'],
        'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        'tags' => ['nullable', 'array'],
        'tags.*' => ['integer', 'exists:tags,id'],
    ];
}

public function messages(): array
{
    return [
        'title.required' => 'Please enter a task title.',
        'title.max' => 'The task title cannot exceed 255 characters.',
        'status.required' => 'Please select a task status.',
        'status.in' => 'The selected task status is invalid.',
        'priority.required' => 'Please select a task priority.',
        'priority.in' => 'The selected task priority is invalid.',
        'due_date.date' => 'Please enter a valid due date.',
        'due_date.after_or_equal' => 'The due date cannot be earlier than today.',
        'assigned_to.exists' => 'The selected user does not exist.',
        'tags.array' => 'The selected tags are invalid.',
        'tags.*.exists' => 'One of the selected tags does not exist.',
    ];
}

}
