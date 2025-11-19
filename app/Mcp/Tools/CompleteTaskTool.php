<?php

namespace App\Mcp\Tools;

use App\Models\Task;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class CompleteTaskTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Mark a task as complete or incomplete. If completed is true, sets completed_at to now. If false, clears completed_at.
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
            'completed' => 'required|boolean',
        ]);

        $task = Task::where('id', $validated['task_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$task) {
            return Response::text('Task not found or you do not have permission to update it.', 404);
        }

        $task->update([
            'completed_at' => $validated['completed'] ? now() : null,
        ]);

        $status = $validated['completed'] ? 'completed' : 'marked as active';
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
            'task_id' => $schema->integer()->required()->description('The ID of the task to update'),
            'completed' => $schema->boolean()->required()->description('True to mark as complete, false to mark as active'),
        ];
    }
}
