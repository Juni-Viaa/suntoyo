<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Suntoyo') }} — Katalog Produk</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#333333] bg-gradient-to-b from-[#E30613]/10 via-[#F5F5F5] to-[#F5F5F5] min-h-screen">
        <nav class="bg-[#E30613] text-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
                <a href="{{ route('catalog.index') }}" class="text-xl font-extrabold tracking-tight">
                    SUNTOYO<span class="font-light opacity-80"> INDONESIA</span>
                </a>
                <a href="{{ Auth::check() && Auth::user()->is_admin ? route('dashboard') : route('login') }}"
                   class="rounded bg-white/15 hover:bg-white/25 px-4 py-2 text-sm font-medium">
                    {{ Auth::check() && Auth::user()->is_admin ? 'Dashboard Admin' : 'Login Admin' }}
                </a>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </body>
</html>
