<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Eliminar conta
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            A eliminação da conta apaga permanentemente os seus dados e registos. Guarde previamente qualquer informação de que ainda precise.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Eliminar conta</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                Tem a certeza de que pretende eliminar a conta?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Esta acção é permanente. Introduza a sua palavra-passe para confirmar.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Palavra-passe" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Palavra-passe"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Eliminar conta
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
