<?php

namespace App\Mcp\Tools;

use App\Models\Task;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class UpdateTaskTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Update an existing task. Provide the task ID and any fields you want to update (name, description, due_date, priority).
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
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $task = Task::where('id', $validated['task_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$task) {
            return Response::text('Task not found or you do not have permission to update it.', 404);
        }

        $updateData = [];
        if (isset($validated['name'])) {
            $updateData['name'] = $validated['name'];
        }
        if (isset($validated['description'])) {
            $updateData['description'] = $validated['description'];
        }
        if (isset($validated['due_date'])) {
            $updateData['due_date'] = $validated['due_date'];
        }
        if (isset($validated['priority'])) {
            $updateData['priority'] = $validated['priority'];
        }

        $task->update($updateData);

        return Response::text("Task '{$task->name}' (ID: {$task->id}) updated successfully.");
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
            'name' => $schema->string()->description('New name/title for the task'),
            'description' => $schema->string()->description('New description for the task'),
            'due_date' => $schema->string()->format('date')->description('New due date in YYYY-MM-DD format'),
            'priority' => $schema->string()->enum(['low', 'medium', 'high'])->description('New priority level'),
        ];
    }
}
