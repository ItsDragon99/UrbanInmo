<div>
    <x-ui.modal :show="$open" close="close" title="Confirmar eliminación" max-width="md">
        <div class="flex gap-4">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-clay-100 text-clay-600 dark:bg-clay-950 dark:text-clay-400">
                <x-ui.icon name="trash" />
            </span>
            <div class="space-y-3 text-sm">
                <p>¿Seguro que quieres eliminar <strong>{{ $name ?: 'este registro' }}</strong>? Esta acción no se puede deshacer.</p>
                @if ($model === 'real-estate')
                    <p class="text-stone-500">Se borrarán también sus fotos, su historial de rentas y sus reseñas.</p>
                @elseif ($model === 'user')
                    <p class="text-stone-500">Se borrarán también sus inmuebles, rentas y reseñas.</p>
                @endif

                @if ($this->requiresTyping())
                    <x-ui.field label="Escribe «{{ $name }}» para confirmar" for="confirm-text" error="confirmation">
                        <input id="confirm-text" type="text" wire:model.live="confirmation" class="form-input" autocomplete="off">
                    </x-ui.field>
                @endif
            </div>
        </div>

        <x-slot:footer>
            <x-ui.button variant="secondary" wire:click="close">Cancelar</x-ui.button>
            <x-ui.button variant="danger" icon="trash" wire:click="delete" wire:loading.attr="disabled"
                :disabled="$this->requiresTyping() && trim($confirmation) !== $name">Eliminar</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
</div>
