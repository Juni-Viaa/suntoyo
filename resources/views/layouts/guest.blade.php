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

        <style>
            :root{--red:#E30613;--red-dark:#C10811;--ink:#17171d;--muted:#666875}
            .guest-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 16px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);background:#fff url('{{ asset('images/background.png') }}') center top / cover no-repeat fixed}
            .guest-shell{width:100%;max-width:420px;display:flex;flex-direction:column;align-items:center;gap:20px}
            .guest-logo img{display:block;height:52px;width:auto;object-fit:contain}
            .guest-card{width:100%;padding:30px 32px;border:1px solid rgba(255,255,255,.92);border-radius:27px;background:rgba(255,255,255,.55);box-shadow:0 18px 48px rgba(122,46,73,.10),inset 0 1px 0 #fff;backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px)}
            .guest-footer{font-size:11px;color:var(--muted);font-weight:600}
            @media(max-width:560px){.guest-card{padding:24px 20px;border-radius:23px}.guest-logo img{height:42px}}
        </style>
    </head>
    <body>
        @include('partials.skeleton')

        <div class="guest-page">
            <div class="guest-shell">
                <div class="guest-logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Suntoyo Indonesia">
                    </a>
                </div>

                <div class="guest-card">
                    {{ $slot }}
                </div>

                <div class="guest-footer">Suntoyo Indonesia</div>
            </div>
        </div>
    </body>
</html>
