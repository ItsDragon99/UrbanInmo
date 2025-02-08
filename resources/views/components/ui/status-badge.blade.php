@props(['occupied'])

<x-ui.badge :color="$occupied ? 'clay' : 'brand'" {{ $attributes }}>{{ $occupied ? 'Ocupado' : 'Disponible' }}</x-ui.badge>
