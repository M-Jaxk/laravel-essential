<x-frontend.base>
    <div class="space-y-10">
        {{-- <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            <x-forms.form action="/search" class="mt-6" method="GET">
                <x-forms.input label="Frist Name" name="first_name" type="number"/>
            </x-forms.form>

        </section> --}}

        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Create a New Todo</h1>

            <x-forms.form action="/todos/create" class="mt-6" method="GET">
                <x-forms.input label="Title" name="title" type="text"/>
                <x-forms.input label="Description" name="description" type="text"/>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create</button>
            </x-forms.form>

        </section>
    </div>
</x-frontend.base>
