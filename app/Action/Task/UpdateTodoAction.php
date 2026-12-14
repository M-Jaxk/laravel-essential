<?php

declare(strict_types=1);

namespace App\Action\Task;

use App\Contracts\TodoInterface;
use App\Models\Todo;
use Illuminate\Support\Facades\DB;

final readonly class UpdateTodoAction
{
    public function __construct(
        private NormalizeTodoPrioritiesAction $normalizeTodoPrioritiesAction,
        private TodoInterface $todo,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Todo $todo, array $data): Todo
    {
        return DB::transaction(function () use ($todo, $data): Todo {
            $oldProjectId = $todo->project_id === null ? null : (int) $todo->project_id;
            $newProjectId = isset($data['project_id']) ? (int) $data['project_id'] : null;

            if ($oldProjectId !== $newProjectId) {
                $data['priority'] = $this->todo->nextPriorityForProject(
                    $newProjectId,
                    lockForUpdate: true,
                );
            }

            /** @var Todo $todo */
            $todo = $this->todo->update($todo, $data);

            if ($oldProjectId !== $newProjectId) {
                $this->normalizeTodoPrioritiesAction->execute($oldProjectId);
                $this->normalizeTodoPrioritiesAction->execute($newProjectId);
            }

            return $todo;
        });
    }
}
