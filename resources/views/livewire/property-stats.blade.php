<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
    <x-ui.button :href="route('rental.show', $realEstate)" variant="ghost" size="sm" icon="arrow-left" wire:navigate>Volver al inmueble</x-ui.button>

    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-stone-500">Historial y reseñas</p>
            <h1 class="font-serif text-3xl font-semibold">{{ $realEstate->title }}</h1>
        </div>
        @if ($stats['rating'])
            <div class="flex items-center gap-2">
                <x-ui.rating :value="$stats['rating']" size="size-5" />
                <span class="font-semibold">{{ $stats['rating'] }}</span>
            </div>
        @endif
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-ui.stat label="Rentas registradas" :value="$stats['rentals']" />
        <x-ui.stat label="Meses rentado" :value="$stats['months']" />
        <x-ui.stat label="Estancia promedio" :value="$stats['average_stay'] ? $stats['average_stay'].' meses' : '—'" />
        <x-ui.stat label="Calificación" :value="$stats['rating'] ?? '—'" :hint="$reviews->count().' reseñas'" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <x-slot:header>
                <h2 class="font-semibold">Línea de tiempo de ocupación</h2>
                <div class="flex items-center gap-4 text-xs text-stone-500">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-brand-700"></span>Finalizada</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-clay-500"></span>En curso</span>
                </div>
            </x-slot:header>

            @if ($rentals->isEmpty())
                <x-ui.empty title="Sin rentas registradas" icon="calendar" />
            @else
                <div wire:ignore x-data x-init="
                    const t = chartTheme();
                    new ApexCharts($refs.chart, {
                        chart: { type: 'rangeBar', height: {{ 90 + 45 * $rentals->count() }}, toolbar: { show: false }, background: 'transparent', fontFamily: 'Figtree, sans-serif' },
                        theme: { mode: t.mode },
                        plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '55%' } },
                        series: [{ name: 'Renta', data: @js($timeline) }],
                        xaxis: { type: 'datetime', labels: { style: { colors: t.text } } },
                        yaxis: { labels: { style: { colors: t.text } } },
                        grid: { borderColor: t.grid },
                        tooltip: { x: { format: 'dd MMM yyyy' } },
                    }).render();
                ">
                    <div x-ref="chart"></div>
                </div>
            @endif
        </x-ui.card>

        <x-ui.card>
            <x-slot:header><h2 class="font-semibold">Distribución de calificaciones</h2></x-slot:header>
            <div class="space-y-3">
                @foreach ($distribution as $stars => $count)
                    @php($pct = $reviews->count() ? round($count / $reviews->count() * 100) : 0)
                    <div class="flex items-center gap-3 text-sm">
                        <span class="inline-flex w-10 shrink-0 items-center gap-1 text-stone-500">{{ $stars }} <x-ui.star class="size-3" /></span>
                        <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-stone-100 dark:bg-stone-800">
                            <div class="h-full rounded-full bg-clay-400" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="w-8 shrink-0 text-right text-stone-500">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <x-ui.card :padding="false" class="overflow-hidden lg:col-span-1">
            <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800"><h2 class="font-semibold">Periodos de renta</h2></div>
            <ul class="divide-y divide-stone-100 dark:divide-stone-800">
                @forelse ($rentals as $i => $rental)
                    <li class="px-5 py-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium">Renta {{ $i + 1 }}</span>
                            @if ($rental->rent_end)
                                <span class="text-xs text-stone-500">{{ round($rental->rent_start->diffInMonths($rental->rent_end)) }} meses</span>
                            @else
                                <x-ui.badge color="brand">En curso</x-ui.badge>
                            @endif
                        </div>
                        <p class="mt-0.5 text-stone-500">
                            {{ $rental->rent_start->translatedFormat('d M Y') }} — {{ $rental->rent_end?->translatedFormat('d M Y') ?? 'actualidad' }}
                        </p>
                        @if ($rental->reason_end)
                            <p class="mt-0.5 text-xs text-stone-400">{{ $rental->reason_end }}</p>
                        @endif
                    </li>
                @empty
                    <li class="px-5 py-6 text-center text-sm text-stone-500">Sin rentas.</li>
                @endforelse
            </ul>
        </x-ui.card>

        <div class="space-y-3 lg:col-span-2">
            <h2 class="font-semibold">Reseñas ({{ $reviews->count() }})</h2>
            @forelse ($reviews as $review)
                <x-review :review="$review" />
            @empty
                <x-ui.empty title="Aún no hay reseñas" icon="star" />
            @endforelse
        </div>
    </div>
</div>
