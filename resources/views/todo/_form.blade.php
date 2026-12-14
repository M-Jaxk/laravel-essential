<form action="{{ $action }}" method="POST" class="mt-8 space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="title" class="mb-2 block text-sm font-medium text-slate-200">Task name</label>
        <input id="title" name="title" value="{{ old('title', $todo?->title) }}" required maxlength="150"
            class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-white placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none">
        @error('title')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-slate-200">Description (optional)</label>
        <textarea id="description" name="description" rows="4" maxlength="1000"
            class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-white placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none">{{ old('description', $todo?->description) }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="project_id" class="mb-2 block text-sm font-medium text-slate-200">Project</label>
        <select id="project_id" name="project_id"
            class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-white focus:border-indigo-400 focus:outline-none">
            <option value="">No project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}"
                    @selected((string) old('project_id', $todo?->project_id ?? ($selectedProjectId ?? '')) === (string) $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
        @error('project_id')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
            class="rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400">
            Save task
        </button>
        <a href="{{ route('home') }}" class="px-3 py-2 text-sm text-slate-300 hover:text-white">Cancel</a>
    </div>
</form>
