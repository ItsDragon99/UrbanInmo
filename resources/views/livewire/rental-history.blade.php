<div>
    <x-ui.modal :show="$open" close="close" :title="'Rentas · '.($realEstate?->title ?? '')" max-width="2xl">
        @if ($editing !== null)
            <form wire:submit="save" class="mb-6 space-y-4 rounded-md border border-brand-200 bg-brand-50/50 p-4 dark:border-brand-900 dark:bg-brand-950/30">
                <h3 class="font-semibold">{{ $editing ? 'Editar renta' : 'Registrar renta' }}</h3>

                <div class="relative">
                    <x-ui.field label="Inquilino" for="rh-tenant" error="user_id">
                        <input id="rh-tenant" type="text" wire:model.live.debounce.300ms="tenantSearch" class="form-input" placeholder="Busca por nombre…" autocomplete="off">
                    </x-ui.field>
                    @if ($candidates->isNotEmpty())
                        <ul class="absolute z-10 mt-1 w-full overflow-hidden rounded-lg border border-stone-200 bg-white dark:border-stone-700 dark:bg-stone-900">
                            @foreach ($candidates as $candidate)
                                <li wire:key="cand-{{ $candidate->id }}">
                                    <button type="button" wire:click="selectTenant({{ $candidate->id }})" class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm hover:bg-stone-50 dark:hover:bg-stone-800">
                                        <x-ui.avatar :user="$candidate" size="xs" /> {{ $candidate->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Inicio" for="rh-start" error="rent_start">
                        <input id="rh-start" type="date" wire:model="rent_start" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Fin (vacío si sigue vigente)" for="rh-end" error="rent_end">
                        <input id="rh-end" type="date" wire:model="rent_end" class="form-input">
                    </x-ui.field>
                </div>
                <x-ui.field label="Motivo de término" for="rh-reason" error="reason_end">
                    <input id="rh-reason" type="text" wire:model="reason_end" class="form-input" placeholder="Fin de contrato">
                </x-ui.field>

                <div class="flex justify-end gap-2">
                    <x-ui.button variant="secondary" size="sm" wire:click="cancelForm">Cancelar</x-ui.button>
                    <x-ui.button type="submit" size="sm" icon="check">Guardar</x-ui.button>
                </div>
            </form>
        @else
            <div class="mb-4 flex justify-end">
                <x-ui.button size="sm" icon="plus" wire:click="startCreate">Registrar renta</x-ui.button>
            </div>
        @endif

        @forelse ($rentals as $rental)
            <div wire:key="rental-{{ $rental->id }}" class="flex items-center gap-3 border-b border-stone-100 py-3 last:border-0 dark:border-stone-800">
                <x-ui.avatar :user="$rental->user" size="sm" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $rental->user->name }}</p>
                    <p class="text-xs text-stone-500">
                        {{ $rental->rent_start->translatedFormat('d M Y') }} — {{ $rental->rent_end?->translatedFormat('d M Y') ?? 'vigente' }}
                        @if ($rental->reason_end) · {{ $rental->reason_end }} @endif
                    </p>
                </div>
                @if (! $rental->rent_end)
                    <x-ui.badge color="brand">Vigente</x-ui.badge>
                @elseif ($rental->comment)
                    <x-ui.rating :value="$rental->comment->rating" size="size-3.5" class="hidden sm:inline-flex" />
                @endif
                <div class="flex">
                    <x-ui.button variant="ghost" size="sm" wire:click="startEdit({{ $rental->id }})" aria-label="Editar"><x-ui.icon name="pencil" class="size-4" /></x-ui.button>
                    <x-ui.button variant="ghost-danger" size="sm" wire:click="delete({{ $rental->id }})" wire:confirm="¿Eliminar esta renta y su reseña?" aria-label="Eliminar"><x-ui.icon name="trash" class="size-4" /></x-ui.button>
                </div>
            </div>
        @empty
            <x-ui.empty title="Sin rentas registradas" icon="key">Registra a tu primer inquilino para empezar el historial.</x-ui.empty>
        @endforelse
    </x-ui.modal>
</div>
