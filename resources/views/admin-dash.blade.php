<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-layouts.head />
</head>

<body>
    @livewire("admin-dashboard")
    <livewire:real-estate-form />
    <livewire:confirm-delete />
</body>

</html>