<?php

namespace App\Mcp\Tools;

use App\Models\Task;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class SetTaskCompletionTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Set a task's completion status. By default marks the task as complete. Set completed to false to mark it as active/incomplete.
    MARKDOWN;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return Response::text('Authentication required', 401);
        }

        $validated = $request->validate([
            'task_id' => 'required|integer|exists:tasks,id',
            'completed' => 'nullable|boolean',
        ]);

        $completed = $validated['completed'] ?? true;

        $task = Task::where('id', $validated['task_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$task) {
            return Response::text('Task not found or you do not have permission to update it.', 404);
        }

        $task->update([
            'completed_at' => $completed ? now() : null,
        ]);

        $status = $completed ? 'completed' : 'marked as active';
        return Response::text("Task '{$task->name}' (ID: {$task->id}) {$status} successfully.");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'task_id' => $schema->integer()->required()->description('The ID of the task'),
            'completed' => $schema->boolean()->description('Set to true to mark as complete, false to mark as active/incomplete. Defaults to true'),
        ];
    }
}
