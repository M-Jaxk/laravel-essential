@props(['todos' => []])
@forelse ($todos as $todo)
    <div class="flex items-center p-4 border bg-gray-200 rounded-md">
        <div class="flex-grow">
            <h2 class="font-bold text-lg text-gray-500">{{ $todo->title }}</h2>
        </div>
        <div class="flex-grow">
            <span class="text-2xl">
                @if ($todo->completed)
                    <span class="text-green-500">✔</span>
                @else
                    <span class="text-red-500">✘</span>
                @endif
            </span>
        </div>
        <div class="flex-grow">
            <p class="text-gray-500">{{ $todo->description }}</p>
        </div>
        <div class="ml-4 flex items-center space-x-4">
            @if ($todo->completed)
                <form action="/todos/{{ $todo->id }}/incomplete" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Incomplete</button>
                </form>
            @else
                <form action="/todos/{{ $todo->id }}/incomplete" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Incomplete</button>
                </form>
            @endif
            <form action="/todos/{{ $todo->id }}/delete" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
            </form>
        </div>
    </div>
@empty
    <x-empty-todo>There are no todos available.</x-empty-todo>
@endforelse