<?php

declare(strict_types=1);

use App\Models\Todo;
use App\Models\User;

it('can create a todo', function () {
    // Arrange
    $user = User::factory()->create();
    $todo = Todo::factory()->create([
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
    // Action & Assert
    expect($todo)->toBeInstanceOf(Todo::class);
    $this->assertDatabaseHas('todos', [
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
});

it('belongs to a user', function () {
    // Arrange
    $user = User::factory()->create();
    $todo = Todo::factory()->create([
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);

    // Action & Assert
    expect($todo->user->is($user))->toBeTrue();
});
