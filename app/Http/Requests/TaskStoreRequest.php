<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskStoreRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
{
    if ($this->user()->cannot('create', [Task::class, $this->route('project')])) {
        abort(403, 'You are not authorized to create a task for this project.');
        return false;
    }
    // Only the project owner can create tasks.
    return $this->user()->can('create', [
        Task::class,
        $this->route('project')
    ]);
}

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Task title is required.
            'title' => ['required', 'string', 'max:150'],

            // Task description is optional.
            'description' => ['nullable', 'string'],

            // Only the predefined task statuses are accepted.
            'status' => ['required', 'in:todo,in_progress,done'],

            // Only the predefined priorities are accepted.
            'priority' => ['required', 'in:low,medium,high'],

            // Due date is optional.
            'due_date' => ['nullable', 'date','after_or_equal:today'],

            // The assigned user must exist in the users table.
            'assigned_to' => ['nullable', 'exists:users,id'],

            // Selected tags must exist in the tags table.
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    /**
 * Get custom validation messages.
 */
public function messages(): array
{
    return [
        'title.required' => 'Please enter a task title.',
        'title.max' => 'The task title cannot exceed 150 characters.',

        'status.required' => 'Please select a task status.',
        'status.in' => 'The selected task status is invalid.',

        'priority.required' => 'Please select a task priority.',
        'priority.in' => 'The selected task priority is invalid.',

        'due_date.date' => 'Please enter a valid due date.',
        'due_date.after_or_equal'  => 'The due date cannot be earlier than today.',
        'assigned_to.exists' => 'The selected user does not exist.',

        'tags.array' => 'The selected tags are invalid.',
        'tags.*.exists' => 'One of the selected tags does not exist.',
    ];
}
}
