@props(['value' => 0, 'size' => 'size-4'])

<span {{ $attributes->class('inline-flex items-center gap-0.5') }} aria-label="{{ number_format((float) $value, 1) }} de 5">
    @for ($i = 1; $i <= 5; $i++)
        <x-ui.star :filled="$value >= $i - 0.25" :class="$size" />
    @endfor
</span>
