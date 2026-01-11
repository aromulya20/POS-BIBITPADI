<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Penjualan Bibit Padi') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800">

<div class="min-h-screen relative overflow-hidden">

    {{-- 🌱 FULLSCREEN AGRIBUSINESS BACKGROUND --}}
    <div class="absolute inset-0 bg-gradient-to-br
                from-emerald-600
                via-lime-500
                to-teal-600">
    </div>

    {{-- 🌾 TEXTURE --}}
    <div class="absolute inset-0
        bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.18)_1px,transparent_0)]
        bg-[size:18px_18px]
        opacity-20">
    </div>

    {{-- 🌿 BLEND --}}
    <div class="absolute inset-0 bg-white/65 backdrop-blur-[2px]"></div>

    {{-- APP --}}
    <div class="relative z-10 min-h-screen flex flex-col">

        {{-- NAVBAR --}}
        <div class="bg-white/80 backdrop-blur-md shadow-sm border-b border-white/30">
            @include('layouts.navigation')
        </div>

        {{-- HEADER --}}
        @isset($header)
        <header class="px-6 py-6">
            <h1 class="text-3xl font-extrabold text-emerald-700 tracking-tight">
                {{ $header }}
            </h1>
            <p class="text-slate-600 mt-1">
                Sistem Manajemen Penjualan Bibit Padi
            </p>
        </header>
        @endisset

        {{-- MAIN FULL WIDTH --}}
        <main class="flex-1 px-6 pb-10">

            {{-- CONTENT --}}
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset

        </main>

    </div>
</div>

@livewireScripts

</body>
</html>
