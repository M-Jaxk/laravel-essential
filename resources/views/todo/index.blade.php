<x-frontend.base>
    <div class="space-y-10">
        @if (session()->has('success'))
            <div>
                <span class="text-green-500">{{ session()->get('success') }}</span>
            </div>
        @endif
        @if (session()->has('error'))
            <div>
                <span class="text-red-500">{{ session()->get('error') }}</span>
            </div>
        @endif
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
<!-- using with alpinejs-->
{{-- <script>
    function fetchTodos() {
        return {
            completedTodos: [],
            incompleteTodos: [],
            init() {
                axios.get('/fetch/todos')
                    .then(response => {
                        this.completedTodos = response.data.completedTodos;
                        this.incompleteTodos = response.data.incompleteTodos;
                        console.log(this.incompleteTodos);
                    }).catch(error => {
                        console.error(error);
                    });
            },
            changeToIncomplete(id) {
                axios.post(`/todos/${id}/incomplete`, {
                        _method: 'PATCH',
                        _token: '{{ csrf_token() }}'
                    })
                    .then(response => {
                        this.completedTodos = response.data.completedTodos;
                        this.incompleteTodos = response.data.incompleteTodos;
                        console.log(response.data.message);
                        // Optionally, you can add logic to update the UI or show a success message
                    }).catch(error => {
                        console.error(error);
                        // Optionally, you can add logic to handle errors
                    });
            }
        }
    }
</script> --}}
