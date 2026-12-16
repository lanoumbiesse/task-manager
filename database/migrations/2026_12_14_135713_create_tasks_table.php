
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the tasks table migration.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Project relationship.
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            // Assigned user relationship.
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Task information.
            $table->string('title', 150);
            $table->text('description')->nullable();

            // Task status.
            $table->enum('status', [
                'todo',
                'in_progress',
                'done',
            ])->default('todo');

            // Task priority.
            $table->enum('priority', [
                'low',
                'medium',
                'high',
            ])->default('medium');

            $table->date('due_date')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Composite index for user, project and status filtering.
            $table->index(
                ['assigned_to', 'project_id', 'status'],
                'tasks_assigned_project_status_idx'
            );

            // Composite index for user, project and priority filtering.
            $table->index(
                ['assigned_to', 'project_id', 'priority'],
                'tasks_assigned_project_priority_idx'
            );
        });
    }

    /**
     * Reverse the tasks table migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
