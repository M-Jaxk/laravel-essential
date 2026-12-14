<?php

declare(strict_types=1);

use App\Contracts\TodoInterface;

it('provides shared CRUD through the todo repository contract', function () {
    $repository = app(TodoInterface::class);

    $todo = $repository->create([
        'title' => 'Repository task',
        'priority' => 1,
    ]);

    expect($repository->all())->toHaveCount(1)
        ->and($repository->findById($todo->id)?->is($todo))->toBeTrue();

    $updatedTodo = $repository->update($todo, ['title' => 'Updated repository task']);

    expect($updatedTodo->title)->toBe('Updated repository task');
    expect($repository->delete($updatedTodo))->toBeTrue()
        ->and($repository->findById($todo->id))->toBeNull();
});
