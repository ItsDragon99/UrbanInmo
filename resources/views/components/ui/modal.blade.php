@props(['show' => false, 'close', 'title' => null, 'maxWidth' => 'lg'])

@if ($show)
    <div class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto p-4 sm:items-center"
        role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.{{ $close }}()">
        <div class="fixed inset-0 bg-stone-950/40" wire:click="{{ $close }}"></div>

        <div @class([
            'relative w-full rounded-lg border border-stone-200 bg-white text-left shadow-2xl shadow-stone-950/20 dark:border-stone-800 dark:bg-stone-900',
            'max-w-md' => $maxWidth === 'md',
            'max-w-lg' => $maxWidth === 'lg',
            'max-w-2xl' => $maxWidth === '2xl',
            'max-w-4xl' => $maxWidth === '4xl',
        ])>
            <div class="flex items-center justify-between border-b border-stone-200 px-6 py-4 dark:border-stone-800">
                <h2 class="font-serif text-lg font-semibold">{{ $title }}</h2>
                <button type="button" wire:click="{{ $close }}" class="rounded-md p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-600 dark:hover:bg-stone-800" aria-label="Cerrar">
                    <x-ui.icon name="x" />
                </button>
            </div>
            <div class="max-h-[75vh] overflow-y-auto px-6 py-5">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="flex justify-end gap-3 border-t border-stone-200 px-6 py-4 dark:border-stone-800">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
@endif
