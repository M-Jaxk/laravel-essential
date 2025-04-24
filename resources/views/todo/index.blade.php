<x-frontend.base>
    <div class="space-y-10">
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Completed Todos</h1>
            <x-todo-list :todos="$completedTodos" />
        </section>

        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Incomplete Todos</h1>
            <x-todo-list :todos="$incompleteTodos" />
        </section>
    </div>
</x-frontend.base>
