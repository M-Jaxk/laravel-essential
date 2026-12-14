<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Action\Project\CreateProjectAction;
use App\Http\Requests\CreateProjectRequest;
use Illuminate\Http\RedirectResponse;

final class ProjectController extends Controller
{
    public function store(
        CreateProjectRequest $createProjectRequest,
        CreateProjectAction $createProjectAction,
    ): RedirectResponse {
        $project = $createProjectAction->execute($createProjectRequest->validated('name'));

        return to_route('home', ['project_id' => $project->id])
            ->with('success', 'Project created.');
    }
}
