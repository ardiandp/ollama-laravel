<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::post('/chat', [ChatController::class, 'store']);
Route::get('/health/ollama', [ChatController::class, 'health']);
