<x-frontend.base>
    <div class="space-y-10">
    <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            <x-forms.form action="/search" class="mt-6" method="GET">
                {{-- <x-forms.input :label="false" name="q" placeholder="Web Developer..." /> --}}
            </x-forms.form>
            
        </section>
    </div>
</x-frontend.base>