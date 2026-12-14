<x-frontend.base>
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('home') }}" class="text-sm text-indigo-300 hover:text-indigo-200">&larr; Back to tasks</a>
        <h1 class="mt-4 text-3xl font-semibold text-white">{{ $todo->title }}</h1>
        <p class="mt-2 text-sm text-slate-400">
            Priority #{{ $todo->priority }}
            @if ($todo->project)
                · {{ $todo->project->name }}
            @endif
        </p>
        @if ($todo->description)
            <p class="mt-6 whitespace-pre-line text-slate-300">{{ $todo->description }}</p>
        @endif
        <a href="{{ route('todos.edit', $todo) }}"
            class="mt-8 inline-flex rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            Edit task
        </a>
    </div>
</x-frontend.base>
