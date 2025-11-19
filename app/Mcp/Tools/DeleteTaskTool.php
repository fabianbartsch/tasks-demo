<?php

namespace App\Mcp\Tools;

use App\Models\Task;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;

#[IsDestructive]
class DeleteTaskTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Delete a task permanently. This action cannot be undone.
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
        ]);

        $task = Task::where('id', $validated['task_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$task) {
            return Response::text('Task not found or you do not have permission to delete it.', 404);
        }

        $taskName = $task->name;
        $task->delete();

        return Response::text("Task '{$taskName}' (ID: {$validated['task_id']}) deleted successfully.");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'task_id' => $schema->integer()->required()->description('The ID of the task to delete'),
        ];
    }
}
