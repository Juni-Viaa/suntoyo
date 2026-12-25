<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Suntoyo') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#333333] antialiased bg-gradient-to-br from-[#E30613] via-[#C10811] to-[#7A050B]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10">
            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" class="text-4xl font-extrabold tracking-tight text-white drop-shadow">
                    SUNTOYO<span class="text-white/70 font-light"> INDONESIA</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 glass-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
