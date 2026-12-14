<?php

declare(strict_types=1);

namespace App\Action\Task;

use App\Contracts\TodoInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final readonly class ReorderTodosAction
{
    public function __construct(
        private TodoInterface $todo,
    ) {}

    /**
     * @param  array<int, int>  $orderedIds
     */
    public function execute(?int $projectId, array $orderedIds): void
    {
        DB::transaction(function () use ($projectId, $orderedIds): void {
            $currentIds = $this->todo->orderedIdsForProject($projectId, lockForUpdate: true);

            $submittedIds = $orderedIds;
            sort($currentIds);
            sort($submittedIds);

            if ($currentIds !== $submittedIds) {
                throw ValidationException::withMessages([
                    'ordered_ids' => 'The task list changed. Refresh the page and try again.',
                ]);
            }

            $this->todo->persistOrderWithoutTimestamps($orderedIds);
        });
    }
}
