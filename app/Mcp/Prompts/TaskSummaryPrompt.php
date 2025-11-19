<?php

namespace App\Mcp\Prompts;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

class TaskSummaryPrompt extends Prompt
{
    /**
     * The prompt's description.
     */
    protected string $description = <<<'MARKDOWN'
        Generate a summary of the user's tasks, including statistics about completed vs active tasks, priorities, and upcoming due dates.
    MARKDOWN;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return Response::text('Authentication required', 401);
        }

        $filter = $request->get('filter', 'all');
        
        $query = Task::where('user_id', $user->id);
        
        if ($filter === 'active') {
            $query->whereNull('completed_at');
        } elseif ($filter === 'completed') {
            $query->whereNotNull('completed_at');
        }

        $tasks = $query->get();
        
        $total = $tasks->count();
        $completed = $tasks->whereNotNull('completed_at')->count();
        $active = $tasks->whereNull('completed_at')->count();
        
        $highPriority = $tasks->where('priority', 'high')->whereNull('completed_at')->count();
        $mediumPriority = $tasks->where('priority', 'medium')->whereNull('completed_at')->count();
        $lowPriority = $tasks->where('priority', 'low')->whereNull('completed_at')->count();
        
        $upcomingDue = $tasks->whereNull('completed_at')
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now())
            ->where('due_date', '<=', now()->addDays(7))
            ->count();
        
        $overdue = $tasks->whereNull('completed_at')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->count();

        $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        
        $prompt = <<<MARKDOWN
# Task Summary

## Overview
- **Total Tasks**: {$total}
- **Active**: {$active}
- **Completed**: {$completed}
- **Completion Rate**: {$completionRate}%

## Priority Breakdown (Active Tasks)
- **High Priority**: {$highPriority}
- **Medium Priority**: {$mediumPriority}
- **Low Priority**: {$lowPriority}

## Upcoming & Overdue
- **Due in Next 7 Days**: {$upcomingDue}
- **Overdue**: {$overdue}

## Recommendations
Based on the current task status, consider:
1. Focus on completing {$highPriority} high-priority active tasks
2. Address {$overdue} overdue tasks immediately
3. Plan for {$upcomingDue} tasks due in the next week
MARKDOWN;

        return Response::text($prompt);
    }

    /**
     * Get the prompt's arguments.
     *
     * @return array<int, \Laravel\Mcp\Server\Prompts\Argument>
     */
    public function arguments(): array
    {
        return [
            new Argument(
                name: 'filter',
                description: 'Filter tasks: all, active, or completed',
                required: false
            ),
        ];
    }
}
