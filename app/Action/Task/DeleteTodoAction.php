<?php

declare(strict_types=1);

namespace App\Action\Task;

use App\Contracts\TodoInterface;
use App\Models\Todo;
use Exception;
use Illuminate\Support\Facades\DB;

final readonly class DeleteTodoAction
{
    public function __construct(
        private NormalizeTodoPrioritiesAction $normalizeTodoPrioritiesAction,
        private TodoInterface $todo,
    ) {}

    /**
     * @throws Exception
     */
    public function execute(Todo $todo): void
    {
        DB::transaction(function () use ($todo): void {
            $projectId = $todo->project_id === null ? null : (int) $todo->project_id;

            if (! $this->todo->delete($todo)) {
                throw new Exception('Unable to delete the task.');
            }

            $this->normalizeTodoPrioritiesAction->execute($projectId);
        });
    }
}
