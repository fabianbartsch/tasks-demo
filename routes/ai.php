<?php

use App\Mcp\Servers\TaskServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

Route::prefix('mcp')->middleware(['api.token'])->group(function () {
    Mcp::web('tasks', TaskServer::class);
});

