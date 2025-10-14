<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite(['resources/css/app.css'])
        @livewireStyles
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/image/icon/favicon.ico') }}">

        <title>{{ $title ?? 'Ilab PPLG Neskar' }}</title>
        @fluxAppearance()
    </head>
    <body class="flex flex-col h-screen overflow-hidden">
            <livewire:header />

            {{-- kalau URL bukan /admin, tampilkan page lainnya --}}
            @if (!request()->is('admin*'))
                <livewire:jadwal />
            @endif

            <livewire:admin />

            
        @fluxScripts
        @vite(['resources/js/app.js'])
        @LivewireScripts
    </body>
</html>
