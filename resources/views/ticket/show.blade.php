<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Event Ticket - {{ $participant->event->name }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
        .print-only { display: none; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Ticket Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-8 text-white">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold mb-2">EVENT TICKET</h1>
                        <p class="text-blue-100">{{ $participant->event->name }}</p>
                    </div>
                </div>

                <!-- Ticket Content -->
                <div class="p-6">
                    <!-- Event Information -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Event Details</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Date & Time</p>
                                <p class="font-medium">{{ $participant->event->event_date->format('F d, Y') }}</p>
                                <p class="font-medium">{{ $participant->event->event_date->format('g:i A') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Venue</p>
                                <p class="font-medium">{{ $participant->event->venue }}</p>
                                @if($participant->event->venue_address)
                                    <p class="text-sm text-gray-600">{{ $participant->event->venue_address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Participant Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Participant Information</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Name</p>
                                    <p class="font-medium">{{ $participant->name }}</p>
                                </div>
                                @if($participant->department)
                                    <div>
                                        <p class="text-sm text-gray-600">Department</p>
                                        <p class="font-medium">{{ $participant->department }}</p>
                                    </div>
                                @endif
                                @if($participant->registration_data['group'] ?? null)
                                    <div>
                                        <p class="text-sm text-gray-600">Group</p>
                                        <p class="font-medium">{{ $participant->registration_data['group'] }}</p>
                                    </div>
                                @endif
                                @if($participant->registration_data['description'] ?? null)
                                    <div>
                                        <p class="text-sm text-gray-600">Description</p>
                                        <p class="font-medium">{{ $participant->registration_data['description'] }}</p>
                                    </div>
                                @endif
                                @if($participant->sport_category)
                                    <div>
                                        <p class="text-sm text-gray-600">Sport Category</p>
                                        <p class="font-medium">{{ $participant->sport_category }}</p>
                                    </div>
                                @endif
                                @if($participant->registered_at)
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-gray-600">Registered On</p>
                                        <p class="font-medium text-green-600">
                                            <i class="fas fa-calendar-check mr-1"></i>
                                            {{ $participant->registered_at->format('l, d F Y \a\t H:i:s') }} WIB
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- QR Code -->
                    <div class="mb-6 text-center">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Check-in QR Code</h3>
                        @if($participant->qr_code_path)
                            <div class="inline-block p-4 bg-white border-2 border-gray-200 rounded-lg">
                                <img src="{{ Storage::url($participant->qr_code_path) }}"
                                     alt="QR Code"
                                     class="w-48 h-48 mx-auto"
                                     onerror="console.error('QR Code failed to load:', this.src); this.onerror=null; this.parentElement.innerHTML='<p class=\'text-red-500\'>QR Code failed to load</p><p class=\'text-xs text-gray-500 mt-2\'>Path: {{ $participant->qr_code_path }}</p>';">
                            </div>
                        @else
                            <div class="inline-block p-8 bg-gray-100 border-2 border-gray-200 rounded-lg">
                                <p class="text-gray-500">QR Code not available</p>
                            </div>
                        @endif
                        <p class="text-sm text-gray-600 mt-2">Present this QR code at the event for check-in</p>
                    </div>

                    <!-- Check-in Status -->
                    <div class="mb-6">
                        @if($participant->checkin)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-green-800">Checked In</p>
                                        <p class="text-sm text-green-600">{{ $participant->checkin->checked_in_at->format('d F Y \a\t H:i:s') }} WIB</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-yellow-800">Not Checked In</p>
                                        <p class="text-sm text-yellow-600">Present this ticket at the event entrance</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Ticket Information -->
                    <div class="border-t pt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <p><strong>Ticket ID:</strong> {{ $participant->id }}</p>
                                <p><strong>Registration Date:</strong> {{ $participant->registered_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $participant->status)) }}</p>
                                @if($participant->ticket_sent_at)
                                    <p><strong>Ticket Sent:</strong> {{ $participant->ticket_sent_at->format('M d, Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-gray-50 px-6 py-4 no-print">
                    <div class="flex justify-center">
                        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150">
                            Print Ticket
                        </button>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4 no-print">
                <h4 class="font-medium text-blue-900 mb-2">Important Instructions</h4>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>• Please arrive at least 15 minutes before the event starts</li>
                    <li>• Present this ticket (printed or on your mobile device) at the entrance</li>
                    <li>• The QR code will be scanned for check-in</li>
                    <li>• Keep this ticket with you throughout the event</li>
                    @if($participant->event->instructions)
                        <li>• {{ $participant->event->instructions }}</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>


</body>
</html>
