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
        // Retrieve the project from route model binding.
        $project = $this->route('project');

        // Check whether the authenticated user can view this project.
        return $project instanceof Project
            && $this->user()->can('view', $project);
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
