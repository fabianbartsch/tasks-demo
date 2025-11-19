<?php

namespace App\Mcp\Resources;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

class UserTasksResource extends Resource
{
    /**
     * The resource's description.
     */
    protected string $description = <<<'MARKDOWN'
        Access user information and task statistics for the authenticated user.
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

        $totalTasks = $user->tasks()->count();
        $activeTasks = $user->tasks()->whereNull('completed_at')->count();
        $completedTasks = $user->tasks()->whereNotNull('completed_at')->count();
        $highPriorityTasks = $user->tasks()->where('priority', 'high')->whereNull('completed_at')->count();

        $data = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'statistics' => [
                'total_tasks' => $totalTasks,
                'active_tasks' => $activeTasks,
                'completed_tasks' => $completedTasks,
                'high_priority_active' => $highPriorityTasks,
                'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
            ],
        ];

        return Response::text(json_encode($data, JSON_PRETTY_PRINT));
    }
}
