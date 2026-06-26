@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0a0b">

    <title>{{ $title ? $title.' — '.config('app.name') : config('app.name').' — Esports Analytics' }}</title>
    <meta name="description" content="CRIMSON — аналитика киберспортивных матчей CS2 и Dota 2: расписание, результаты, статистика команд и игроков.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-bg text-muted font-sans selection:text-white">
    <div class="relative flex min-h-screen flex-col">
        <x-nav />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-footer />
    </div>

    @livewireScripts
</body>
</html>
