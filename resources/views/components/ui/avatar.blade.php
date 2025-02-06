@props(['user', 'size' => 'md'])

@php
    $sizes = ['xs' => 'size-6 text-[10px]', 'sm' => 'size-8 text-xs', 'md' => 'size-10 text-sm', 'lg' => 'size-16 text-xl', 'xl' => 'size-24 text-3xl'];
    $initials = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('');
    $colors = ['bg-brand-700', 'bg-clay-600', 'bg-stone-700', 'bg-brand-500', 'bg-clay-800'];
@endphp

@if ($user->photo)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" {{ $attributes->class([$sizes[$size], 'shrink-0 rounded-full object-cover']) }}>
@else
    <span title="{{ $user->name }}" {{ $attributes->class([$sizes[$size], $colors[$user->id % count($colors)], 'inline-flex shrink-0 select-none items-center justify-center rounded-full font-semibold uppercase text-white']) }}>
        {{ $initials }}
    </span>
@endif
