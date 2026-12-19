<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;

class TaskStatusUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user()->cannot('updateStatus', $this->route('task'))) {
            abort(403, 'You are not authorized to update the status of this task.');
            return false;
        }
        // Only the project owner or the assigned user can update the task status.
        return $this->user()->can('updateStatus', $this->route('task'));
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Only the three supported task statuses are accepted.
            'status' => ['required', 'in:todo,in_progress,done'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Please select a task status.',
            'status.in' => 'The selected task status is invalid.',
        ];
    }
}
