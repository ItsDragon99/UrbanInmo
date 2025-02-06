@props(['role'])

@php
    $role = $role instanceof \App\Enums\Role ? $role : \App\Enums\Role::from($role);
@endphp

<x-ui.badge :color="match ($role) { \App\Enums\Role::Admin => 'ink', \App\Enums\Role::Mod => 'brand', default => 'stone' }" {{ $attributes }}>
    {{ $role->label() }}
</x-ui.badge>
