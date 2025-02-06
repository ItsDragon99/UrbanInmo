<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-layouts.head />
</head>

<body class="h-svh overflow-y-hidden">
    @livewire("profile")
</body>

</html>
