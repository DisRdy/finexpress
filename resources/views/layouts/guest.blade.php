<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FIN Express') }} — Login</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('LogoFIN.svg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-fin-charcoal antialiased bg-gradient-to-br from-fin-surface via-white to-slate-100">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="w-full sm:max-w-md px-6 sm:px-8 py-8 bg-white shadow-xl shadow-slate-200/70 border border-slate-200/80 rounded-2xl">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-500">
                &copy; {{ date('Y') }} FIN Express &mdash; Admin Portal
            </p>
        </div>
    </body>
</html>
