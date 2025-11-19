# MCP Server for Tasks Demo

This Laravel application includes a Model Context Protocol (MCP) server that provides AI clients with tools, prompts, and resources for managing tasks.

## Overview

The MCP server is registered at `/mcp/tasks` and provides:

- **5 Tools**: Create, List, Update, Delete, and Set Task Completion
- **2 Prompts**: Task summary and task planning guides
- **2 Resources**: Task data and user statistics

## Server Registration

The server is registered in `routes/ai.php`:

```php
Mcp::web('tasks', TaskServer::class);
```

This exposes the MCP server at the endpoint: `/mcp/tasks`

## Tools

### 1. CreateTaskTool
Creates a new task for the authenticated user.

**Input Schema:**
- `name` (required): Task name/title
- `description` (optional): Task description
- `due_date` (optional): Due date in YYYY-MM-DD format
- `priority` (optional): One of 'low', 'medium', 'high' (default: 'medium')

### 2. ListTasksTool
Lists tasks with filtering options.

**Input Schema:**
- `filter` (optional): 'all', 'active', or 'completed'
- `priority` (optional): Filter by 'low', 'medium', or 'high'
- `limit` (optional): Maximum number of tasks to return (1-100, default: 50)

### 3. UpdateTaskTool
Updates an existing task.

**Input Schema:**
- `task_id` (required): The ID of the task to update
- `name` (optional): New task name
- `description` (optional): New description
- `due_date` (optional): New due date in YYYY-MM-DD format
- `priority` (optional): New priority level

### 4. DeleteTaskTool
Permanently deletes a task (marked as destructive).

**Input Schema:**
- `task_id` (required): The ID of the task to delete

### 5. SetTaskCompletionTool
Sets a task's completion status. By default marks the task as complete.

**Input Schema:**
- `task_id` (required): The ID of the task
- `completed` (optional): Boolean - true to mark as complete, false to mark as active/incomplete (defaults to true)

## Prompts

### 1. TaskSummaryPrompt
Generates a comprehensive summary of the user's tasks including statistics, priority breakdown, and recommendations.

**Arguments:**
- `filter` (optional): 'all', 'active', or 'completed'

### 2. TaskPlanningPrompt
Generates a task planning guide with prioritized action items, overdue tasks, and upcoming deadlines.

**Arguments:** None

## Resources

### 1. TasksResource
Provides access to task data in JSON format.

**Query Parameters:**
- `filter` (optional): 'all', 'active', or 'completed'
- `priority` (optional): Filter by priority level

### 2. UserTasksResource
Provides user information and task statistics.

**Query Parameters:** None

## Usage

### Testing with MCP Inspector

You can test the MCP server using Laravel's built-in inspector:

```bash
php artisan mcp:inspector tasks
```

### Starting the MCP Server

To start the MCP server:

```bash
php artisan mcp:start tasks
```

### Authentication

All tools, prompts, and resources require authentication via Bearer token.

**Getting Your API Token:**
1. Log in to the web application
2. Go to your Profile page
3. Scroll to the "API Token" section
4. Click "Generate Token"
5. Copy the token immediately (you won't be able to see it again)

**Using Your Token:**
Include the token in the `Authorization` header when making requests to the MCP server:

```
Authorization: Bearer YOUR_API_TOKEN_HERE
```

**Security Notes:**
- Tokens are hashed and stored securely in the database
- Each user can have only one active token at a time
- Generating a new token automatically revokes the old one
- Keep your token secure and never share it publicly
- If your token is compromised, revoke it immediately and generate a new one

## Example Usage

### Creating a Task via MCP

```json
{
  "name": "Complete project documentation",
  "description": "Write comprehensive documentation for the API",
  "due_date": "2025-12-01",
  "priority": "high"
}
```

### Listing Active Tasks

```json
{
  "filter": "active",
  "priority": "high",
  "limit": 10
}
```

### Updating a Task

```json
{
  "task_id": 1,
  "name": "Updated task name",
  "priority": "medium"
}
```

## Security

- All operations are scoped to the authenticated user's tasks
- Users cannot access or modify tasks belonging to other users
- Delete operations are marked as destructive and require explicit confirmation

## Integration

This MCP server can be integrated with AI clients that support the Model Context Protocol, such as:

- Claude Desktop
- Cursor
- Other MCP-compatible AI assistants

The server exposes a standard MCP JSON-RPC interface over HTTP, making it compatible with any MCP client.

