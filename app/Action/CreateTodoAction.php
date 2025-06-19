<?php

declare(strict_types=1);

namespace App\Action;

use Exception;
use App\Models\Todo;

final class CreateTodoAction
{
    /**
     * Summary of __invoke
     *
     * @param  array<string,mixed>  $data
     */
    public function execute(array $data): void
    {
        $data['completed'] = false;
        $data['user_id'] = 2;
        $todo = Todo::create($data);
        if (!$todo) {
            throw new Exception('Something went wrong');
        }
    }
}


