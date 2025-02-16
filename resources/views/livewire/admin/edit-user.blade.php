<div>
    <x-ui.modal :show="$open" close="close" title="Editar usuario" max-width="md">
        @if ($user)
            <form id="edit-user-form" wire:submit="save" class="space-y-4">
                <div class="flex items-center gap-4">
                    @if ($photo && method_exists($photo, 'temporaryUrl'))
                        <img src="{{ $photo->temporaryUrl() }}" alt="" class="size-16 rounded-full object-cover">
                    @else
                        <x-ui.avatar :user="$user" size="lg" />
                    @endif
                    <label class="cursor-pointer text-sm font-medium text-brand-600 hover:underline">
                        Cambiar foto
                        <input type="file" wire:model="photo" accept="image/*" class="sr-only">
                    </label>
                </div>
                @error('photo') <p class="form-error">{{ $message }}</p> @enderror

                <x-ui.field label="Nombre" for="eu-name" error="name">
                    <input id="eu-name" type="text" wire:model="name" class="form-input">
                </x-ui.field>
                <x-ui.field label="Email" for="eu-email" error="email">
                    <input id="eu-email" type="email" wire:model="email" class="form-input">
                </x-ui.field>
                <x-ui.field label="Teléfono" for="eu-phone" error="phone">
                    <input id="eu-phone" type="tel" maxlength="10" wire:model="phone" class="form-input">
                </x-ui.field>

                @if ($this->canChangeRole())
                    <x-ui.field label="Rol" for="eu-role" error="role">
                        <select id="eu-role" wire:model="role" class="form-input">
                            @foreach ($roles as $option)
                                <option value="{{ $option->value }}">{{ $option->label() }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                @else
                    <p class="flex items-center gap-2 text-sm text-stone-500">
                        Rol: <x-ui.role-badge :role="$user->role" />
                        <span class="text-xs">(solo un administrador puede cambiarlo)</span>
                    </p>
                @endif
            </form>
        @endif

        <x-slot:footer>
            <x-ui.button variant="secondary" wire:click="close">Cancelar</x-ui.button>
            <x-ui.button type="submit" form="edit-user-form" icon="check">Guardar</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
</div>
