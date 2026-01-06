<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $event->name }} - Registration Closed</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-900">{{ $event->name }}</h1>
                <p class="mt-2 text-gray-600">{{ $event->venue }} • {{ $event->event_date->format('F d, Y \a\t g:i A') }}</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Closed</h2>
                        
                        @if(!$event->allow_registration)
                            <p class="text-gray-600 mb-4">
                                Registration for this event is currently not available. 
                                The event organizer may still be preparing the participant roster.
                            </p>
                        @elseif($event->registration_start && now()->lt($event->registration_start))
                            <p class="text-gray-600 mb-4">
                                Registration for this event has not yet opened.
                            </p>
                            <p class="text-sm text-gray-500 mb-4">
                                Registration will open on: {{ $event->registration_start->format('F d, Y \a\t g:i A') }}
                            </p>
                        @elseif($event->registration_end && now()->gt($event->registration_end))
                            <p class="text-gray-600 mb-4">
                                Registration for this event has closed.
                            </p>
                            <p class="text-sm text-gray-500 mb-4">
                                Registration closed on: {{ $event->registration_end->format('F d, Y \a\t g:i A') }}
                            </p>
                        @else
                            <p class="text-gray-600 mb-4">
                                Registration for this event is currently closed.
                            </p>
                        @endif

                        @if($event->description)
                            <div class="mt-8 text-left">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">About This Event</h3>
                                <p class="text-gray-600">{{ $event->description }}</p>
                            </div>
                        @endif

                        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 mb-2">Event Details</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Date:</strong> {{ $event->event_date->format('F d, Y') }}</p>
                                    <p><strong>Time:</strong> {{ $event->event_date->format('g:i A') }}</p>
                                    <p><strong>Venue:</strong> {{ $event->venue }}</p>
                                    @if($event->venue_address)
                                        <p><strong>Address:</strong> {{ $event->venue_address }}</p>
                                    @endif
                                </div>
                            </div>

                            @if($event->registration_start || $event->registration_end)
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 mb-2">Registration Period</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        @if($event->registration_start)
                                            <p><strong>Opens:</strong> {{ $event->registration_start->format('F d, Y \a\t g:i A') }}</p>
                                        @endif
                                        @if($event->registration_end)
                                            <p><strong>Closes:</strong> {{ $event->registration_end->format('F d, Y \a\t g:i A') }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600">
                                If you believe you should have access to register for this event, 
                                please contact the event organizer directly.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t">
            <div class="max-w-4xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-gray-500">
                    Powered by Event Management System
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
