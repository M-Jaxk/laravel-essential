<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Action\CreateTodoAction;
use App\Http\Requests\CreateTodoRequest;
use App\Models\Todo;
use Exception;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class TodoController extends Controller
{
    public function __construct()
    {
        Gate::authorize('viewAny', Todo::class);
    }

    public function index()
    {
        Gate::authorize('view', Todo::class);

        return view('todo.index', [
            'completedTodos' => Todo::query()->where('completed', true)->get(),
            'incompleteTodos' => Todo::query()->where('completed', false)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTodoRequest $createTodoRequest, CreateTodoAction $createTodoAction): RedirectResponse
    {
        $data = $createTodoRequest->validated();
        $data['completed'] = false;
        $data['user_id'] = 2;
        try {
            $createTodoAction->execute($data);

            return to_route('todos.index')->with('success', 'Todo created successfully');
        } catch (Exception $exception) {
            return redirect()->back()->withErrors(['error' => $exception->getMessage()]);
        }

    }

    public function show(Todo $todo)
    {
        return view('todo.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }

    public function markAsIncomplete(Todo $todo)
    {
        $todo->update(['completed' => false]);

        return to_route('home');
    }

    public function markAsComplete(Todo $todo)
    {
        $todo->update(['completed' => true]);

        return to_route('home');

    }
}
