<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6
                bg-gradient-to-br from-brand-dark via-brand to-brand-light relative overflow-hidden">

        <!-- Decoración de fondo -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 w-[28rem] h-[28rem] rounded-full bg-brand-accent blur-3xl"></div>
        </div>

        <!-- Logo y nombre -->
        <div class="relative z-10 mb-6 flex flex-col items-center">
            <a href="/" class="text-white">
                <x-application-logo class="w-16 h-16 fill-current text-white" />
            </a>
            <span class="mt-3 text-white text-xl font-semibold tracking-wide">
                {{ config('app.name', 'Portal Académico') }}
            </span>
        </div>

        <!-- Tarjeta -->
        <div class="relative z-10 w-full sm:max-w-md px-8 py-8 bg-white shadow-2xl rounded-2xl
                    border border-white/20">
            {{ $slot }}
        </div>

        <p class="relative z-10 mt-6 text-sm text-white/70">
            &copy; {{ date('Y') }} {{ config('app.name', 'Portal Académico') }} — UATF
        </p>
    </div>
</body>
</html>