<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\TodoInterface;
use App\Models\Todo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Todo>
 */
final class TodoRepository extends BaseRepository implements TodoInterface
{
    /**
     * @return Collection<int, Todo>
     */
    public function allOrdered(?int $projectId = null): Collection
    {
        return $this->query()
            ->with('project')
            ->when($projectId !== null, fn ($query) => $query->where('project_id', $projectId))
            ->orderBy('project_id')
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    public function loadProject(Todo $todo): Todo
    {
        return $todo->load('project');
    }

    /**
     * @return Collection<int, Todo>
     */
    public function orderedForProject(?int $projectId): Collection
    {
        return $this->query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array<int, int>
     */
    public function orderedIdsForProject(?int $projectId, bool $lockForUpdate = false): array
    {
        $builder = $this->query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id');

        if ($lockForUpdate) {
            $builder->lockForUpdate();
        }

        return $builder
            ->pluck('id')
            ->map(static fn (int|string $id): int => (int) $id)
            ->all();
    }

    public function nextPriorityForProject(?int $projectId, bool $lockForUpdate = false): int
    {
        $builder = $this->query()
            ->where('project_id', $projectId)
            ->orderByDesc('priority');

        if ($lockForUpdate) {
            $builder->lockForUpdate();
        }

        return ((int) ($builder->value('priority') ?? 0)) + 1;
    }

    /**
     * @param  array<int, int>  $orderedIds
     */
    public function persistOrderWithoutTimestamps(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            $this->query()
                ->whereKey($id)
                ->toBase()
                ->update(['priority' => $index + 1]);
        }
    }

    protected function query(): Builder
    {
        return Todo::query();
    }
}
