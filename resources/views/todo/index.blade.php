<x-frontend.base>
    <div class="space-y-8">
        @if (session('success'))
            <p class="rounded-lg border border-emerald-800 bg-emerald-950/60 px-4 py-3 text-emerald-200">
                {{ session('success') }}
            </p>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-800 bg-rose-950/60 px-4 py-3 text-rose-200">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-indigo-300">Stay on track</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white sm:text-4xl">Your tasks</h1>
                <p class="mt-2 text-slate-400">Drag tasks to update their priority.</p>
            </div>
            <form action="{{ route('home') }}" method="GET" class="flex items-end gap-3">
                <div>
                    <label for="project-filter" class="mb-1 block text-sm font-medium text-slate-300">Project</label>
                    <select id="project-filter" name="project_id"
                        class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <option value="">All projects</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected($selectedProject?->is($project))>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium hover:bg-slate-800"
                    type="submit">Filter</button>
            </form>
        </header>

        <details class="rounded-xl border border-slate-800 bg-slate-900/60 p-4">
            <summary class="cursor-pointer font-medium text-slate-200">Add a project</summary>
            <form action="{{ route('projects.store') }}" method="POST" class="mt-4 flex flex-col gap-3 sm:flex-row">
                @csrf
                <label class="sr-only" for="project-name">Project name</label>
                <input id="project-name" name="name" type="text" maxlength="100" required
                    placeholder="Project name"
                    class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-white placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none">
                <button type="submit"
                    class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-semibold hover:bg-slate-800">
                    Create project
                </button>
            </form>
        </details>

        <div x-data="taskReordering()" class="space-y-8">
            <p x-show="error" x-text="error" role="alert"
                class="rounded-lg border border-rose-800 bg-rose-950/60 px-4 py-3 text-rose-200"></p>

            @forelse ($todos->groupBy(fn ($todo) => $todo->project?->name ?? 'No project') as $projectName => $groupTodos)
                @php($groupProjectId = $groupTodos->first()->project_id)
                <section class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900/50">
                    <div class="flex items-center justify-between border-b border-slate-800 px-5 py-4">
                        <h2 class="font-semibold text-white">{{ $projectName }}</h2>
                        <span class="text-sm text-slate-400">{{ $groupTodos->count() }}
                            {{ \Illuminate\Support\Str::plural('task', $groupTodos->count()) }}</span>
                    </div>

                    <ol data-task-list data-project-id="{{ $groupProjectId ?? '' }}"
                        data-reorder-url="{{ route('todos.reorder') }}" class="divide-y divide-slate-800">
                        @foreach ($groupTodos as $todo)
                            <li data-task-id="{{ $todo->id }}" draggable="true"
                                @dragstart="startDrag($event)" @dragend="draggedId = null"
                                @dragover.prevent @drop.prevent.stop="saveOrder($event)"
                                class="flex items-start gap-4 px-5 py-4 transition hover:bg-slate-800/50">
                                <span aria-label="Drag to reorder" title="Drag to reorder"
                                    class="mt-1 cursor-grab select-none text-slate-500 active:cursor-grabbing">⠿</span>
                                <span class="mt-0.5 min-w-9 rounded-md bg-indigo-950 px-2 py-1 text-center text-xs font-semibold text-indigo-200">
                                    #{{ $todo->priority }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <h3 class="{{ $todo->completed ? 'text-slate-500 line-through' : 'text-white' }} font-medium">
                                        {{ $todo->title }}
                                    </h3>
                                    @if ($todo->description)
                                        <p class="mt-1 whitespace-pre-line text-sm text-slate-400">{{ $todo->description }}</p>
                                    @endif
                                    <p class="mt-2 text-xs text-slate-500">
                                        Updated {{ $todo->updated_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <form action="{{ route($todo->completed ? 'todos.markAsIncomplete' : 'todos.markAsComplete', $todo) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            aria-label="{{ $todo->completed ? 'Reopen task' : 'Complete task' }}"
                                            title="{{ $todo->completed ? 'Reopen task' : 'Complete task' }}"
                                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-emerald-400/25 bg-emerald-400/10 px-3 text-emerald-300 transition hover:border-emerald-300/60 hover:bg-emerald-400/20 hover:text-emerald-200 focus:outline-none focus:ring-2 focus:ring-emerald-400/50"
                                            type="submit">
                                            @if ($todo->completed)
                                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg>
                                                <span class="hidden text-sm font-medium md:inline">Reopen</span>
                                            @else
                                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m5 12 4 4L19 6" />
                                                </svg>
                                                <span class="hidden text-sm font-medium md:inline">Complete</span>
                                            @endif
                                        </button>
                                    </form>
                                    <a aria-label="Edit task" title="Edit task"
                                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-indigo-400/25 bg-indigo-400/10 px-3 text-indigo-300 transition hover:border-indigo-300/60 hover:bg-indigo-400/20 hover:text-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-400/50"
                                        href="{{ route('todos.edit', $todo) }}">
                                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m15 5 4 4" />
                                            <path d="M4 20h4l11-11a2.83 2.83 0 0 0-4-4L4 16v4Z" />
                                        </svg>
                                        <span class="hidden text-sm font-medium md:inline">Edit</span>
                                    </a>
                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button aria-label="Delete task" title="Delete task"
                                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-rose-400/25 bg-rose-400/10 px-3 text-rose-300 transition hover:border-rose-300/60 hover:bg-rose-400/20 hover:text-rose-200 focus:outline-none focus:ring-2 focus:ring-rose-400/50"
                                            type="submit">
                                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 7h16" />
                                                <path d="M10 11v6M14 11v6" />
                                                <path d="m5 7 1 14h12l1-14M9 7V4h6v3" />
                                            </svg>
                                            <span class="hidden text-sm font-medium md:inline">Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @empty
                <div class="rounded-xl border border-dashed border-slate-700 px-6 py-14 text-center">
                    <h2 class="text-lg font-semibold text-white">No tasks yet</h2>
                    <p class="mt-2 text-slate-400">
                        @if ($selectedProject)
                            Add the first task to {{ $selectedProject->name }}.
                        @else
                            Create a task to get started.
                        @endif
                    </p>
                    <a href="{{ route('todos.create', $selectedProject ? ['project_id' => $selectedProject->id] : []) }}"
                        class="mt-5 inline-flex rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                        Create task
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-frontend.base>
