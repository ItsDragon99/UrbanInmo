<div class="space-y-4">
    @forelse ($this->inbox as $message)
        <x-ui.card wire:key="msg-{{ $message->id }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="font-semibold">{{ $message->name }}</p>
                    <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-stone-500">
                        <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-1 hover:text-brand-600"><x-ui.icon name="mail" class="size-4" />{{ $message->email }}</a>
                        <a href="tel:{{ $message->phone }}" class="inline-flex items-center gap-1 hover:text-brand-600"><x-ui.icon name="phone" class="size-4" />{{ $message->phone }}</a>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-stone-400">{{ $message->created_at->translatedFormat('d M Y, H:i') }}</span>
                    <x-ui.button variant="ghost-danger" size="sm" wire:click="deleteMessage({{ $message->id }})" wire:confirm="¿Eliminar este mensaje?" aria-label="Eliminar">
                        <x-ui.icon name="trash" class="size-4" />
                    </x-ui.button>
                </div>
            </div>
            @if ($message->realEstate)
                <a href="{{ route('rental.show', $message->realEstate) }}" wire:navigate class="mt-3 inline-flex items-center gap-1 text-xs font-medium text-brand-600 dark:text-brand-400">
                    <x-ui.icon name="building" class="size-4" /> {{ $message->realEstate->title }}
                </a>
            @endif
            <p class="mt-3 text-stone-700 dark:text-stone-300">{{ $message->message }}</p>
        </x-ui.card>
    @empty
        <x-ui.empty title="Tu bandeja está vacía" icon="mail">Aquí verás los mensajes que te envíen desde la ficha de tus inmuebles.</x-ui.empty>
    @endforelse
</div>
