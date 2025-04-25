<?php

declare(strict_types=1);

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('home');

Route::patch('/todos/{todo}/incomplete', [TodoController::class, 'markAsIncomplete'])
    ->name('todos.markAsIncomplete');
Route::patch('/todos/{todo}/complete', [TodoController::class, 'markAsComplete'])
    ->name('todos.markAsComplete');
Route::resource('/todos', TodoController::class);
