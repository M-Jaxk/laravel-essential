<x-frontend.base>
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('home') }}" class="text-sm text-indigo-300 hover:text-indigo-200">&larr; Back to tasks</a>
        <h1 class="mt-4 text-3xl font-semibold text-white">Create a task</h1>
        <p class="mt-2 text-slate-400">Priority is assigned automatically at the end of the selected project.</p>

        @include('todo._form', [
            'action' => route('todos.store'),
            'method' => 'POST',
            'todo' => null,
        ])
    </div>
</x-frontend.base>
