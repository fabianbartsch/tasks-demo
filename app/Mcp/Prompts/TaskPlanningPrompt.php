<?php

namespace App\Mcp\Prompts;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

class TaskPlanningPrompt extends Prompt
{
    /**
     * The prompt's description.
     */
    protected string $description = <<<'MARKDOWN'
        Generate a task planning guide based on the user's current tasks, helping prioritize and organize work effectively.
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

        $activeTasks = Task::where('user_id', $user->id)
            ->whereNull('completed_at')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END")
            ->orderBy('due_date', 'asc')
            ->get();

        if ($activeTasks->isEmpty()) {
            return Response::text("Great! You have no active tasks. Time to plan new ones or take a well-deserved break!");
        }

        $highPriority = $activeTasks->where('priority', 'high');
        $overdue = $activeTasks->filter(fn($task) => $task->due_date && $task->due_date->isPast());
        $dueSoon = $activeTasks->filter(fn($task) => $task->due_date && $task->due_date->isFuture() && $task->due_date->lte(now()->addDays(3)));

        $prompt = <<<MARKDOWN
# Task Planning Guide

## Immediate Actions Required
MARKDOWN;

        if ($overdue->isNotEmpty()) {
            $prompt .= "\n\n### ⚠️ Overdue Tasks ({$overdue->count()})\n";
            foreach ($overdue->take(5) as $task) {
                $prompt .= "- **{$task->name}** (Due: {$task->due_date->format('M d, Y')}) - Priority: {$task->priority}\n";
            }
        }

        if ($highPriority->isNotEmpty()) {
            $prompt .= "\n### 🔴 High Priority Tasks ({$highPriority->count()})\n";
            foreach ($highPriority->take(5) as $task) {
                $dueInfo = $task->due_date ? " (Due: {$task->due_date->format('M d, Y')})" : "";
                $prompt .= "- **{$task->name}**{$dueInfo}\n";
            }
        }

        if ($dueSoon->isNotEmpty()) {
            $prompt .= "\n### ⏰ Due Soon ({$dueSoon->count()} tasks due in next 3 days)\n";
            foreach ($dueSoon->take(5) as $task) {
                $prompt .= "- **{$task->name}** (Due: {$task->due_date->format('M d, Y')}) - Priority: {$task->priority}\n";
            }
        }

        $prompt .= <<<MARKDOWN

## Suggested Action Plan

1. **Start with overdue tasks** - These need immediate attention
2. **Tackle high-priority items** - Focus on tasks marked as high priority
3. **Address upcoming deadlines** - Plan ahead for tasks due soon
4. **Work through medium/low priority** - Complete remaining tasks systematically

## Tips
- Break down large tasks into smaller, manageable steps
- Set realistic deadlines and update them as needed
- Review and update task priorities regularly
- Celebrate completing tasks to maintain motivation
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
        return [];
    }
}
