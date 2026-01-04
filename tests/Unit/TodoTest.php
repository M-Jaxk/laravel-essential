<?php

declare(strict_types=1);

use App\Action\CreateTodoAction;
use App\Action\DeleteTodoAction;
use App\Models\Todo;
use App\Models\User;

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

it('can create a todo', function () {
    // Arrange
    $user = User::factory()->create();
    // dd($user);
    $data = [
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ];
    // Action
    (new CreateTodoAction)->execute($data);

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
    $todo = Todo::factory()->create([
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
    (new DeleteTodoAction)->execute($todo);
    $this->assertDatabaseMissing('todos', [
        'id' => $todo->id,
        'user_id' => $user->id,
        'title' => 'Test Todo',
        'description' => 'Test Description',
        'completed' => false,
    ]);
});
