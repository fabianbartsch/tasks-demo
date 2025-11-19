<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\TaskPlanningPrompt;
use App\Mcp\Prompts\TaskSummaryPrompt;
use App\Mcp\Resources\TasksResource;
use App\Mcp\Resources\UserTasksResource;
use App\Mcp\Tools\SetTaskCompletionTool;
use App\Mcp\Tools\CreateTaskTool;
use App\Mcp\Tools\DeleteTaskTool;
use App\Mcp\Tools\ListTasksTool;
use App\Mcp\Tools\UpdateTaskTool;
use Laravel\Mcp\Server;

class TaskServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'Task Management Server';

    /**
     * The MCP server's version.
     */
    protected string $version = '1.0.0';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = <<<'MARKDOWN'
        This server provides tools for managing tasks in a task management application.
        
        Available operations:
        - Create new tasks with name, description, due date, and priority
        - List tasks with filtering options (all, active, completed)
        - Update existing tasks
        - Delete tasks
        - Set task completion status (complete or incomplete)
        
        Tasks have the following properties:
        - name (required): The task title
        - description (optional): Additional details about the task
        - due_date (optional): When the task is due (YYYY-MM-DD format)
        - priority: One of 'low', 'medium', or 'high'
        - completed_at: Timestamp when task was completed (null if not completed)
        
        All operations are scoped to the authenticated user's tasks.
    MARKDOWN;

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        CreateTaskTool::class,
        ListTasksTool::class,
        UpdateTaskTool::class,
        DeleteTaskTool::class,
        SetTaskCompletionTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        TasksResource::class,
        UserTasksResource::class,
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        TaskSummaryPrompt::class,
        TaskPlanningPrompt::class,
    ];
}
