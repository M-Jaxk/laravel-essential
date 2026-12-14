<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="mx-auto max-w-5xl px-5 sm:px-8">
        <nav class="flex items-center justify-between border-b border-slate-800 py-5">
            <a class="text-xl font-semibold tracking-tight text-white" href="{{ route('home') }}">Task Manager</a>
            <a class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400"
                href="{{ route('todos.create') }}">New task</a>
        </nav>

        <main class="mx-auto mt-10 max-w-4xl pb-20">
            {{ $slot }}
        </main>
    </div>

</body>

</html>
