<?php

declare(strict_types=1);

namespace App\Action;

use App\Models\Todo;
use Exception;

final class DeleteTodoAction
{
    /**
     * @throws Exception
     */
    public function execute(Todo $todo): void
    {
        if (! $todo->delete()) {
            throw new Exception('Server Error');
        }
    }
}
