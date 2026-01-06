<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gradient-to-br from-background to-primary-light text-text-dark">
        <div class="relative min-h-screen flex flex-col items-center justify-center">

            @if (Route::has('login'))
                <div class="absolute top-0 right-0 p-6 text-right">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-text-dark hover:text-accent focus:outline focus:outline-2 focus:rounded-sm focus:outline-accent bg-card px-4 py-2 rounded-lg shadow-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-text-dark hover:text-accent focus:outline focus:outline-2 focus:rounded-sm focus:outline-accent bg-card px-4 py-2 rounded-lg shadow-sm">Log in</a>
                    @endauth
                </div>
            @endif

            <div class="max-w-7xl mx-auto p-6 lg:p-8 text-center">
                <div class="flex justify-center mb-8">
                    <div class="bg-gradient-to-r from-primary to-secondary p-6 rounded-full shadow-xl">
                        <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-20 w-auto">
                    </div>
                </div>

                <div class="mt-8">
                    <h1 class="text-5xl font-bold text-text-dark mb-4">Event Management Platform</h1>
                    <p class="mt-4 text-xl text-text-light max-w-2xl mx-auto">
                        Your trusted partner for creating, managing, and tracking event participation with professional excellence.
                    </p>
                </div>

                <div class="mt-12 flex items-center justify-center gap-x-6">
                    <a href="{{ route('login') }}" class="rounded-lg bg-gradient-to-r from-primary to-secondary px-6 py-3 text-lg font-semibold text-text-dark shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 border border-accent/30">Get Started</a>
                </div>
            </div>
        </div>
    </body>
</html>
