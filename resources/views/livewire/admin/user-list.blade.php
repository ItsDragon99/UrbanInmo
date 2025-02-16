<div>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-ui.icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre o email…" class="form-input pl-9">
        </div>
        <select wire:model.live="role" class="form-input sm:w-48">
            <option value="">Todos los roles</option>
            @foreach ($roles as $option)
                <option value="{{ $option->value }}">{{ $option->label() }}</option>
            @endforeach
        </select>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-sand-50 text-xs text-stone-500 dark:border-stone-800 dark:bg-stone-900">
                    <tr>
                        <th class="px-5 py-3 font-medium">Usuario</th>
                        <th class="px-5 py-3 font-medium">Rol</th>
                        <th class="hidden px-5 py-3 font-medium md:table-cell">Teléfono</th>
                        <th class="hidden px-5 py-3 font-medium md:table-cell">Inmuebles</th>
                        <th class="hidden px-5 py-3 font-medium lg:table-cell">Alta</th>
                        <th class="px-5 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody wire:loading.class="opacity-50" class="divide-y divide-stone-100 dark:divide-stone-800">
                    @forelse ($users as $user)
                        <tr wire:key="u-{{ $user->id }}" class="hover:bg-stone-50/60 dark:hover:bg-stone-800/40">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :user="$user" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate font-medium">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs text-stone-400">(tú)</span>@endif</p>
                                        <p class="truncate text-xs text-stone-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3"><x-ui.role-badge :role="$user->role" /></td>
                            <td class="hidden px-5 py-3 text-stone-600 md:table-cell dark:text-stone-400">{{ $user->phone ?? '—' }}</td>
                            <td class="hidden px-5 py-3 md:table-cell">{{ $user->real_estates_count }}</td>
                            <td class="hidden px-5 py-3 text-stone-500 lg:table-cell">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1">
                                    @can('update', $user)
                                        <x-ui.button variant="ghost" size="sm" x-on:click="$dispatch('edit-user', { id: {{ $user->id }} })" aria-label="Editar"><x-ui.icon name="pencil" class="size-4" /></x-ui.button>
                                    @endcan
                                    @can('delete', $user)
                                        <x-ui.button variant="ghost-danger" size="sm" x-on:click="$dispatch('confirm-delete', { model: 'user', id: {{ $user->id }} })" aria-label="Eliminar"><x-ui.icon name="trash" class="size-4" /></x-ui.button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-stone-500">No hay usuarios que coincidan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <div class="mt-4">{{ $users->links() }}</div>
</div>
