<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseInterface<Project>
 */
interface ProjectInterface extends BaseInterface
{
    /**
     * @return Collection<int, Project>
     */
    public function allOrderedByName(): Collection;
}
