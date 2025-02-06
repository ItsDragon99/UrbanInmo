@props(['title' => null])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="UrbanInmo: encuentra, publica y administra inmuebles en renta en México.">
<title>{{ $title ? $title.' · ' : '' }}UrbanInmo</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|fraunces:500,600&display=swap" rel="stylesheet" />

{{-- tema antes de pintar para que no parpadee --}}
<script>
    document.documentElement.classList.toggle('dark', localStorage.getItem('dark') === 'true');
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
