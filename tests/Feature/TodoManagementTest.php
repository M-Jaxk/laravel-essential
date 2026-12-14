<?php

declare(strict_types=1);

use App\Models\Project;
use App\Models\Todo;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->withoutVite();
});

it('creates tasks with the next priority in their project', function () {
    $project = Project::query()->create(['name' => 'Work']);
    Todo::query()->create([
        'title' => 'First task',
        'project_id' => $project->id,
        'priority' => 1,
    ]);

    $this->post(route('todos.store'), [
        'title' => 'Second task',
        'project_id' => $project->id,
    ])->assertRedirect(route('home', ['project_id' => $project->id]));

    $this->assertDatabaseHas('todos', [
        'title' => 'Second task',
        'project_id' => $project->id,
        'priority' => 2,
    ]);
});

it('updates a task and appends it to the selected project', function () {
    $oldProject = Project::query()->create(['name' => 'Old project']);
    $newProject = Project::query()->create(['name' => 'New project']);
    $remainingTask = Todo::query()->create([
        'title' => 'Remaining task',
        'project_id' => $oldProject->id,
        'priority' => 1,
    ]);
    $task = Todo::query()->create([
        'title' => 'Task to move',
        'project_id' => $oldProject->id,
        'priority' => 2,
    ]);
    Todo::query()->create([
        'title' => 'Existing new-project task',
        'project_id' => $newProject->id,
        'priority' => 1,
    ]);

    $this->put(route('todos.update', $task), [
        'title' => 'Moved task',
        'project_id' => $newProject->id,
    ])->assertRedirect(route('home', ['project_id' => $newProject->id]));

    $this->assertDatabaseHas('todos', [
        'id' => $remainingTask->id,
        'priority' => 1,
    ]);
    $this->assertDatabaseHas('todos', [
        'id' => $task->id,
        'title' => 'Moved task',
        'project_id' => $newProject->id,
        'priority' => 2,
    ]);
});

it('deletes a task and closes the priority gap', function () {
    $first = Todo::query()->create(['title' => 'First task', 'priority' => 1]);
    $deleted = Todo::query()->create(['title' => 'Deleted task', 'priority' => 2]);
    $last = Todo::query()->create(['title' => 'Last task', 'priority' => 3]);

    $this->delete(route('todos.destroy', $deleted))
        ->assertRedirect(route('home'));

    $this->assertDatabaseMissing('todos', ['id' => $deleted->id]);
    $this->assertDatabaseHas('todos', ['id' => $first->id, 'priority' => 1]);
    $this->assertDatabaseHas('todos', ['id' => $last->id, 'priority' => 2]);
});

it('saves a drag-and-drop order only for the specified project', function () {
    $project = Project::query()->create(['name' => 'Work']);
    $originalUpdatedAt = Carbon::parse('2025-01-01 12:00:00');
    $this->travelTo($originalUpdatedAt);

    $first = Todo::query()->create(['title' => 'First', 'project_id' => $project->id, 'priority' => 1]);
    $second = Todo::query()->create(['title' => 'Second', 'project_id' => $project->id, 'priority' => 2]);
    $unassigned = Todo::query()->create(['title' => 'Unassigned', 'priority' => 1]);

    $this->travelTo($originalUpdatedAt->copy()->addDay());

    $this->patchJson(route('todos.reorder'), [
        'project_id' => $project->id,
        'ordered_ids' => [$second->id, $first->id],
    ])->assertOk();

    $this->assertDatabaseHas('todos', [
        'id' => $second->id,
        'priority' => 1,
        'updated_at' => $originalUpdatedAt->toDateTimeString(),
    ]);
    $this->assertDatabaseHas('todos', [
        'id' => $first->id,
        'priority' => 2,
        'updated_at' => $originalUpdatedAt->toDateTimeString(),
    ]);
    $this->assertDatabaseHas('todos', ['id' => $unassigned->id, 'priority' => 1]);
});

it('rejects reorder requests containing tasks from another project', function () {
    $firstProject = Project::query()->create(['name' => 'First project']);
    $secondProject = Project::query()->create(['name' => 'Second project']);
    $firstTask = Todo::query()->create([
        'title' => 'First project task',
        'project_id' => $firstProject->id,
        'priority' => 1,
    ]);
    $secondTask = Todo::query()->create([
        'title' => 'Second project task',
        'project_id' => $secondProject->id,
        'priority' => 1,
    ]);

    $this->patchJson(route('todos.reorder'), [
        'project_id' => $firstProject->id,
        'ordered_ids' => [$firstTask->id, $secondTask->id],
    ])->assertUnprocessable();
});

it('filters the task list to the selected project', function () {
    $selectedProject = Project::query()->create(['name' => 'Selected project']);
    $otherProject = Project::query()->create(['name' => 'Other project']);
    Todo::query()->create([
        'title' => 'Visible task',
        'project_id' => $selectedProject->id,
        'priority' => 1,
    ]);
    Todo::query()->create([
        'title' => 'Hidden task',
        'project_id' => $otherProject->id,
        'priority' => 1,
    ]);

    $this->get(route('home', ['project_id' => $selectedProject->id]))
        ->assertOk()
        ->assertSee('Visible task')
        ->assertDontSee('Hidden task');
});

it('renders task creation and editing forms', function () {
    $project = Project::query()->create(['name' => 'Personal']);
    $todo = Todo::query()->create([
        'title' => 'Review notes',
        'project_id' => $project->id,
        'priority' => 1,
    ]);

    $this->get(route('todos.create', ['project_id' => $project->id]))
        ->assertOk()
        ->assertSee('Create a task')
        ->assertSee('Personal');

    $this->get(route('todos.edit', $todo))
        ->assertOk()
        ->assertSee('Edit task')
        ->assertSee('Review notes');
});

it('creates projects for task assignment', function () {
    $this->post(route('projects.store'), ['name' => 'Personal'])
        ->assertRedirect(route('home', ['project_id' => 1]));

    $this->assertDatabaseHas('projects', ['name' => 'Personal']);
});
