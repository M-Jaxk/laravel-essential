<x-frontend.base>
    <div class="py-10">
        @if(session()->has('error'))
            <div>
                <span class="text-red-500">{{ session()->get('error') }}</span>
            </div>
        @endif
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Create a New Todo</h1>

            <x-forms.form action="{{ route('todos.store') }}" class="mt-6" method="POST">
                <x-forms.input label="Title" name="title" type="text" />
                <x-forms.input label="Description" name="description" type="text" />
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create</button>
            </x-forms.form>

        </section>
    </div>
</x-frontend.base>