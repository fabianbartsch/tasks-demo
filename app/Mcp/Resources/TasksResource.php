<?php

namespace App\Mcp\Resources;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

class TasksResource extends Resource
{
    /**
     * The resource's description.
     */
    protected string $description = <<<'MARKDOWN'
        Access all tasks for the authenticated user. Can be filtered by status and priority.
    MARKDOWN;

    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return Response::text('Authentication required', 401);
        }

        $filter = $request->input('filter', 'all');
        $priority = $request->input('priority');

        $query = Task::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        if ($filter === 'active') {
            $query->whereNull('completed_at');
        } elseif ($filter === 'completed') {
            $query->whereNotNull('completed_at');
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        $tasks = $query->get();

        $data = $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'name' => $task->name,
                'description' => $task->description,
                'priority' => $task->priority,
                'due_date' => $task->due_date?->format('Y-m-d'),
                'completed_at' => $task->completed_at?->toIso8601String(),
                'created_at' => $task->created_at->toIso8601String(),
            ];
        })->toArray();

        return Response::text(json_encode($data, JSON_PRETTY_PRINT));
    }
}
