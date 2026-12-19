<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Project;

class ProjectTaskFilterRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user()->cannot('view',$this->route('project'))){
            abort(403, 'You are not authorized to view this project.');
            return false;
        }
        // Check whether the authenticated user can view this project.
        return $this->user()->can('view', $this->route('project'));
    }

    /**
     * Define the validation rules for the task status filter.
     */
    public function rules(): array
    {
        return [
            // Allow only valid task statuses.
            'status' => ['nullable', 'in:todo,in_progress,done'],
        ];
    }
}
