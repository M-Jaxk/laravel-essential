<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Todo;
use Gate;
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view('todo.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
