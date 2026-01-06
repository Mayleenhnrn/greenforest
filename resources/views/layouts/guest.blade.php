<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-text-dark antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-background to-primary-light">
            <div class="flex flex-col items-center mb-1">
                <a href="/" class="transform hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-24 w-auto drop-shadow-2xl">
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-card shadow-2xl overflow-hidden sm:rounded-2xl border border-accent/20">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
