@props(['todos' => []])

<div class="flex flex-col space-y-6">
    <div class="flex items-center text-center p-4 border-b font-bold">
        <x-todo-context-title title="Title" />
        <x-todo-context-title title="Status" />
        <x-todo-context-title title="Description" />
        <x-todo-context-title title="Action" />
    </div>

   <x-todo-context :todos="$todos"/>
</div>