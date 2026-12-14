<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseInterface<Todo>
 */
interface TodoInterface extends BaseInterface
{
    /**
     * @return Collection<int, Todo>
     */
    public function allOrdered(?int $projectId = null): Collection;

    public function loadProject(Todo $todo): Todo;

    /**
     * @return Collection<int, Todo>
     */
    public function orderedForProject(?int $projectId): Collection;

    /**
     * @return array<int, int>
     */
    public function orderedIdsForProject(?int $projectId, bool $lockForUpdate = false): array;

    public function nextPriorityForProject(?int $projectId, bool $lockForUpdate = false): int;

    /**
     * @param  array<int, int>  $orderedIds
     */
    public function persistOrderWithoutTimestamps(array $orderedIds): void;
}
