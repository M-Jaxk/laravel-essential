<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ProjectInterface;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Project>
 */
final class ProjectRepository extends BaseRepository implements ProjectInterface
{
    /**
     * @return Collection<int, Project>
     */
    public function allOrderedByName(): Collection
    {
        return $this->query()->orderBy('name')->get();
    }

    protected function query(): Builder
    {
        return Project::query();
    }
}
