<?php

namespace App\Mcp\Tools;

use App\Models\Task;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class ListTasksTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        List tasks for the authenticated user. Can filter by status (all, active, completed) and optionally by priority.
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
            'filter' => 'nullable|in:all,active,completed',
            'priority' => 'nullable|in:low,medium,high',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Task::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        $filter = $validated['filter'] ?? 'all';
        if ($filter === 'active') {
            $query->whereNull('completed_at');
        } elseif ($filter === 'completed') {
            $query->whereNotNull('completed_at');
        }

        if (isset($validated['priority'])) {
            $query->where('priority', $validated['priority']);
        }

        $limit = $validated['limit'] ?? 50;
        $tasks = $query->limit($limit)->get();

        if ($tasks->isEmpty()) {
            return Response::text('No tasks found matching the criteria.');
        }

        $output = "Found {$tasks->count()} task(s):\n\n";
        foreach ($tasks as $task) {
            $status = $task->completed_at ? '✓ Completed' : '○ Active';
            $dueDate = $task->due_date ? " (Due: {$task->due_date->format('M d, Y')})" : '';
            $output .= "- [{$task->id}] {$task->name} - {$status} - Priority: {$task->priority}{$dueDate}\n";
            if ($task->description) {
                $output .= "  Description: {$task->description}\n";
            }
        }

        return Response::text($output);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'filter' => $schema->string()->enum(['all', 'active', 'completed'])->description('Filter tasks by status'),
            'priority' => $schema->string()->enum(['low', 'medium', 'high'])->description('Filter by priority level'),
            'limit' => $schema->integer()->min(1)->max(100)->description('Maximum number of tasks to return'),
        ];
    }
}
