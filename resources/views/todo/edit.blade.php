<x-frontend.base>
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('home', $todo->project_id === null ? [] : ['project_id' => $todo->project_id]) }}"
            class="text-sm text-indigo-300 hover:text-indigo-200">&larr; Back to tasks</a>
        <h1 class="mt-4 text-3xl font-semibold text-white">Edit task</h1>
        <p class="mt-2 text-slate-400">Moving a task to another project adds it at the end of that project's list.</p>

        @include('todo._form', [
            'action' => route('todos.update', $todo),
            'method' => 'PUT',
            'todo' => $todo,
        ])
    </div>
</x-frontend.base>
