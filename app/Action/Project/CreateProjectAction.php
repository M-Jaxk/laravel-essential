<?php

declare(strict_types=1);

namespace App\Action\Project;

use App\Contracts\ProjectInterface;
use App\Models\Project;

final readonly class CreateProjectAction
{
    public function __construct(
        private ProjectInterface $project,
    ) {}

    public function execute(string $name): Project
    {
        /** @var Project $project */
        $project = $this->project->create(['name' => $name]);

        return $project;
    }
}
