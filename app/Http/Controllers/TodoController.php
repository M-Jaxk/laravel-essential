<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Action\Task\CreateTodoAction;
use App\Action\Task\DeleteTodoAction;
use App\Action\Task\ReorderTodosAction;
use App\Action\Task\UpdateTodoAction;
use App\Contracts\ProjectInterface;
use App\Contracts\TodoInterface;
use App\Http\Requests\CreateTodoRequest;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class TodoController extends Controller
{
    public function index(
        Request $request,
        TodoInterface $todo,
        ProjectInterface $project,
    ): View {
        $filters = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
        ]);
        $projectId = isset($filters['project_id']) ? (int) $filters['project_id'] : null;

        $todos = $todo->allOrdered($projectId);
        $projects = $project->allOrderedByName();

        return view('todo.index', [
            'todos' => $todos,
            'projects' => $projects,
            'selectedProject' => $projects->firstWhere('id', $projectId),
        ]);
    }

    public function create(ProjectInterface $project): View
    {
        return view('todo.create', [
            'projects' => $project->allOrderedByName(),
        ]);
    }

    public function store(CreateTodoRequest $createTodoRequest, CreateTodoAction $createTodoAction): RedirectResponse
    {
        $todo = $createTodoAction->execute($createTodoRequest->validated());

        return to_route('home', $todo->project_id === null ? [] : ['project_id' => $todo->project_id])
            ->with('success', 'Task created.');
    }

    public function show(Todo $todo, TodoInterface $todoRepository): View
    {
        return view('todo.show', ['todo' => $todoRepository->loadProject($todo)]);
    }

    public function edit(Todo $todo, ProjectInterface $project): View
    {
        return view('todo.edit', [
            'todo' => $todo,
            'projects' => $project->allOrderedByName(),
        ]);
    }

    public function update(
        CreateTodoRequest $createTodoRequest,
        Todo $todo,
        UpdateTodoAction $updateTodoAction,
    ): RedirectResponse {
        $todo = $updateTodoAction->execute($todo, $createTodoRequest->validated());

        return to_route('home', $todo->project_id === null ? [] : ['project_id' => $todo->project_id])
            ->with('success', 'Task updated.');
    }

    public function destroy(Todo $todo, DeleteTodoAction $deleteTodoAction): RedirectResponse
    {
        $projectId = $todo->project_id === null ? null : (int) $todo->project_id;
        $deleteTodoAction->execute($todo);

        return to_route('home', $projectId === null ? [] : ['project_id' => $projectId])
            ->with('success', 'Task deleted.');
    }

    public function reorder(
        Request $request,
        ReorderTodosAction $reorderTodosAction,
    ): JsonResponse {
        $data = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $reorderTodosAction->execute(
            isset($data['project_id']) ? (int) $data['project_id'] : null,
            array_map('intval', $data['ordered_ids']),
        );

        return response()->json(['message' => 'Task order saved.']);
    }

    public function markAsIncomplete(Todo $todo, TodoInterface $todoRepository): RedirectResponse
    {
        $todoRepository->update($todo, ['completed' => false]);

        return back();
    }

    public function markAsComplete(Todo $todo, TodoInterface $todoRepository): RedirectResponse
    {
        $todoRepository->update($todo, ['completed' => true]);

        return back();
    }
}
