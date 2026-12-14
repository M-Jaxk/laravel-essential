<?php

declare(strict_types=1);

namespace App\Action\Task;

use App\Contracts\TodoInterface;
use App\Models\Todo;
use Illuminate\Support\Facades\DB;

final readonly class CreateTodoAction
{
    public function __construct(
        private TodoInterface $todo,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Todo
    {
        return DB::transaction(function () use ($data): Todo {
            $projectId = isset($data['project_id']) ? (int) $data['project_id'] : null;
            $priority = $this->todo->nextPriorityForProject($projectId, lockForUpdate: true);

            /** @var Todo $todo */
            $todo = $this->todo->create([
                ...$data,
                'priority' => $priority,
            ]);

            return $todo;
        });
    }
}
