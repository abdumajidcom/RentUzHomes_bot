<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/api/webhook', [TelegramController::class, 'webhook']);

// Admin panel
Route::prefix('admin')->group(function () {
    Route::get('/',            [AdminController::class, 'dashboard']);
    Route::get('/users',       [AdminController::class, 'users']);
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);

    Route::get('/questions',         [AdminController::class, 'questions']);
    Route::post('/questions',        [AdminController::class, 'storeQuestion']);
    Route::post('/questions/{id}',   [AdminController::class, 'updateQuestion']);
    Route::delete('/questions/{id}', [AdminController::class, 'deleteQuestion']);

    Route::get('/settings',  [AdminController::class, 'settings']);
    Route::post('/settings', [AdminController::class, 'updateSettings']);
});
