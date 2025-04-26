<?php

declare(strict_types=1);
namespace App\Action;

use App\Models\Todo;

final class DeleteTodoAction
{
    /**
     * @param Todo $todo
     * @throws \Exception
     */
    public function execute(Todo $todo): void
    {
        if (!$todo->delete()) {
            throw new \Exception('Server Error');
        }
    }
}
