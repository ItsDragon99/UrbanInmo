<div class="space-y-6">
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.stat label="Usuarios" :value="$stats['users']" :hint="'+'.$stats['new_users'].' en los últimos 30 días'" />
        <x-ui.stat label="Inmuebles" :value="$stats['properties']" :hint="$stats['occupied'].' ocupados'" />
        <x-ui.stat label="Ocupación" :value="$stats['occupancy'].'%'"
            :hint="'$'.number_format($stats['monthly_income']).' / mes en rentas vigentes'" />
        <x-ui.stat label="Calificación promedio" :value="$stats['rating'] ?: '—'" :hint="$stats['reviews'].' reseñas'" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <x-slot:header><h2 class="font-semibold">Inmuebles por estado</h2></x-slot:header>
            <div wire:ignore x-data x-init="
                const t = chartTheme();
                new ApexCharts($refs.chart, {
                    chart: { type: 'bar', height: 300, toolbar: { show: false }, background: 'transparent', fontFamily: 'Figtree, sans-serif' },
                    theme: { mode: t.mode },
                    plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '60%' } },
                    colors: [t.palette[0]],
                    dataLabels: { enabled: false },
                    series: [{ name: 'Inmuebles', data: @js($byState->values()) }],
                    xaxis: { categories: @js($byState->keys()), labels: { style: { colors: t.text }, formatter: (v) => Math.round(v) }, tickAmount: {{ max(1, $byState->max() ?? 1) }} },
                    yaxis: { labels: { style: { colors: t.text } } },
                    grid: { borderColor: t.grid },
                }).render();
            "><div x-ref="chart"></div></div>
        </x-ui.card>

        <x-ui.card>
            <x-slot:header><h2 class="font-semibold">Por tipo</h2></x-slot:header>
            <div wire:ignore x-data x-init="
                const t = chartTheme();
                new ApexCharts($refs.chart, {
                    chart: { type: 'donut', height: 300, background: 'transparent', fontFamily: 'Figtree, sans-serif' },
                    theme: { mode: t.mode },
                    colors: t.palette,
                    series: @js($byType->values()),
                    labels: @js($byType->keys()),
                    legend: { position: 'bottom', labels: { colors: t.text } },
                    stroke: { colors: [t.mode === 'dark' ? '#111827' : '#ffffff'] },
                    plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total', color: t.text } } } } },
                }).render();
            "><div x-ref="chart"></div></div>
        </x-ui.card>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <x-slot:header>
                <h2 class="font-semibold">Usuarios recientes</h2>
                <x-ui.button :href="route('admin-dashboard', ['tab' => 'users'])" variant="ghost" size="sm" wire:navigate>Ver todos</x-ui.button>
            </x-slot:header>
            <ul class="divide-y divide-stone-100 dark:divide-stone-800">
                @foreach ($latestUsers as $user)
                    <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                        <x-ui.avatar :user="$user" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ $user->name }}</p>
                            <p class="truncate text-xs text-stone-500">{{ $user->email }}</p>
                        </div>
                        <x-ui.role-badge :role="$user->role" />
                    </li>
                @endforeach
            </ul>
        </x-ui.card>

        <x-ui.card>
            <x-slot:header><h2 class="font-semibold">Reseñas recientes</h2></x-slot:header>
            <ul class="divide-y divide-stone-100 dark:divide-stone-800">
                @forelse ($latestReviews as $review)
                    <li class="py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between gap-3">
                            <p class="truncate text-sm"><span class="font-medium">{{ $review->user->name }}</span>
                                <span class="text-stone-500">en {{ $review->rental->realEstate->title }}</span></p>
                            <x-ui.rating :value="$review->rating" size="size-3.5" />
                        </div>
                        <p class="mt-1 line-clamp-1 text-sm text-stone-600 dark:text-stone-400">{{ $review->comment }}</p>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-stone-500">Sin reseñas.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
</div>
