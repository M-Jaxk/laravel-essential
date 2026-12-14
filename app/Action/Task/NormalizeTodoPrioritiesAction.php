<?php

declare(strict_types=1);

namespace App\Action\Task;

use App\Contracts\TodoInterface;

final readonly class NormalizeTodoPrioritiesAction
{
    public function __construct(
        private TodoInterface $todo,
    ) {}

    public function execute(?int $projectId): void
    {
        $todos = $this->todo->orderedForProject($projectId);

        foreach ($todos as $index => $todo) {
            $priority = $index + 1;

            if ($todo->priority !== $priority) {
                $this->todo->update($todo, ['priority' => $priority]);
            }
        }
    }
}
