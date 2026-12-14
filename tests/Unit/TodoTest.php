<?php

declare(strict_types=1);

use App\Action\Task\CreateTodoAction;
use App\Action\Task\DeleteTodoAction;
use App\Models\Todo;
use App\Models\User;

it('belongs to a user', function () {
    // Arrange
    $user = User::factory()->create();
    $todo = Todo::query()->create([
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);

    // Action & Assert
    expect($todo->user->is($user))->toBeTrue();
});

it('can create a todo', function () {
    // Arrange
    $user = User::factory()->create();
    $data = [
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ];
    // Action
    app(CreateTodoAction::class)->execute($data);

    // Assert
    $this->assertDatabaseHas('todos', [
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);

});

it('can delete a todo', function () {
    $user = User::factory()->create();
    $todo = Todo::query()->create([
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
    app(DeleteTodoAction::class)->execute($todo);
    $this->assertDatabaseMissing('todos', [
        'id' => $todo->id,
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
});
