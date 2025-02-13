<div>
    <x-ui.modal :show="$open" close="close" title="Reseñar renta" max-width="md">
        <form id="review-form" wire:submit="save" class="space-y-4">
            <p class="text-sm text-stone-500">¿Cómo fue tu experiencia en <strong class="text-stone-900 dark:text-white">{{ $title }}</strong>?</p>

            <div x-data="{ hover: 0 }" class="flex items-center gap-1">
                @for ($i = 1; $i <= 5; $i++)
                    <button type="button" wire:click="$set('rating', {{ $i }})" x-on:mouseenter="hover = {{ $i }}" x-on:mouseleave="hover = 0"
                        aria-label="{{ $i }} estrellas" class="transition hover:scale-110">
                        <x-ui.star :filled="null" class="size-8"
                            x-bind:class="(hover || {{ $rating }}) >= {{ $i }} ? 'text-clay-400' : 'text-stone-300 dark:text-stone-700'" />
                    </button>
                @endfor
            </div>
            @error('rating') <p class="form-error">{{ $message }}</p> @enderror

            <x-ui.field label="Comentario" for="rv-comment" error="comment">
                <textarea id="rv-comment" rows="4" wire:model="comment" class="form-input" placeholder="Cuéntale a otros inquilinos qué tal el lugar…"></textarea>
            </x-ui.field>
        </form>

        <x-slot:footer>
            <x-ui.button variant="secondary" wire:click="close">Cancelar</x-ui.button>
            <x-ui.button type="submit" form="review-form" icon="star">Publicar reseña</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
</div>
