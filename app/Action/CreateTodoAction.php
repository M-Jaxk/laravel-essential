<?php

declare(strict_types=1);

namespace App\Action;

use App\Models\Todo;
use Exception;

final class CreateTodoAction
{
    /**
     * Summary of __invoke
     *
     * @param  array<string,mixed>  $data
     */
    public function execute(array $data): void
    {
        $data['user_id'] = 1;
        $todo = Todo::create($data);
        if (! $todo) {
            throw new Exception('Something went wrong');
        }
    }
}
