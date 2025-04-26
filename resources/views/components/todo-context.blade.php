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
                <form action="{{ route('todos.markAsIncomplete', $todo->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Incomplete</button>
                </form>
            @else
                <form action="{{ route('todos.markAsComplete', $todo->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Complete</button>
                </form>
            @endif
            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this todo?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
            </form>
        </div>
    </div>
@empty
    <x-empty-todo>There are no todos available.</x-empty-todo>
@endforelse

<!--using with alpinejs -->
{{-- <div>
    <h1 class="font-bold text-4xl">Completed Todos</h1>
    <template x-if="completedTodos.length > 0">
        <template x-for="todo in completedTodos" :key="todo.id">
            <div class="flex items-center p-4 border bg-gray-200 rounded-md">
                <div class="flex-grow">
                    <h2 class="font-bold text-lg text-gray-500" x-text="todo.title"></h2>
                </div>
                <div class="flex-grow">
                    <span class="text-2xl">
                        <template x-if="todo.completed">
                            <span class="text-green-500">✔</span>
                        </template>
                        <template x-if="!todo.completed">
                            <span class="text-red-500">✘</span>
                        </template>
                    </span>
                </div>
                <div class="flex-grow">
                    <p class="text-gray-500" x-text="todo.description"></p>
                </div>
                <div class="ml-4 flex items-center space-x-4">
                    <template x-if="todo.completed">
                        <button x-on:click="changeToIncomplete(todo.id)" type="submit"
                            class="bg-red-500 text-white px-3 py-1 rounded">Incomplete</button>
                    </template>
                    <template x-if="!todo.completed">
                        <button x-data type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Complete</button>
                    </template>
                    <form method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                    </form>
                </div>
            </div>
        </template>
    </template>
</div>

<div>
    <h1 class="font-bold text-4xl">InCompleted Todos</h1>
    <template x-if="incompleteTodos.length > 0">
        <template x-for="todo in incompleteTodos" :key="todo.id">
            <div class="flex items-center p-4 border bg-gray-200 rounded-md">
                <div class="flex-grow">
                    <h2 class="font-bold text-lg text-gray-500" x-text="todo.title"></h2>
                </div>
                <div class="flex-grow">
                    <span class="text-2xl">
                        <template x-if="todo.completed">
                            <span class="text-green-500">✔</span>
                        </template>
                        <template x-if="!todo.completed">
                            <span class="text-red-500">✘</span>
                        </template>
                    </span>
                </div>
                <div class="flex-grow">
                    <p class="text-gray-500" x-text="todo.description"></p>
                </div>
                <div class="ml-4 flex items-center space-x-4">
                    <template x-if="todo.completed">
                        <button x-on:click="changeToIncomplete(todo.id)" type="submit"
                            class="bg-red-500 text-white px-3 py-1 rounded">Incomplete</button>
                    </template>
                    <template x-if="!todo.completed">
                        <button x-data type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Complete</button>
                    </template>
                    <form method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                    </form>
                </div>
            </div>
        </template>
    </template>
</div> --}}
