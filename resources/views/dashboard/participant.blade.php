<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Registrations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Event Registrations</h3>
                    
                    @if($my_registrations->count() > 0)
                        <div class="space-y-4">
                            @foreach($my_registrations as $registration)
                                <div class="border border-gray-200 rounded-lg p-6">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="text-xl font-semibold text-gray-900">{{ $registration->event->name }}</h4>
                                            <p class="text-gray-600 mt-1">{{ $registration->event->venue }}</p>
                                            <p class="text-gray-600">{{ $registration->event->event_date->format('F d, Y \a\t g:i A') }}</p>
                                            
                                            <div class="mt-4">
                                                <p class="text-sm text-gray-600">Registration Status:</p>
                                                @switch($registration->status)
                                                    @case('pending')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                            Pending Verification
                                                        </span>
                                                        <p class="text-sm text-gray-600 mt-2">Your registration is being verified against the participant roster. You will receive an email once verified.</p>
                                                        @break
                                                    
                                                    @case('matched_activated')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Verified & Ticket Sent
                                                        </span>
                                                        <div class="mt-3 space-y-2">
                                                            <a href="{{ $registration->getTicketUrl() }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                                View Ticket
                                                            </a>
                                                            @if($registration->checkin)
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                                                                    Checked In
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @break
                                                    
                                                    @case('duplicate')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                            Duplicate Registration
                                                        </span>
                                                        <p class="text-sm text-gray-600 mt-2">You have already registered for this event. Check your email for the ticket.</p>
                                                        @break
                                                    
                                                    @case('rejected')
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                            Registration Rejected
                                                        </span>
                                                        <p class="text-sm text-gray-600 mt-2">Your registration could not be verified. Please contact the event organizer.</p>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            @if($registration->match_notes)
                                                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                                    <p class="text-sm text-gray-700"><strong>Notes:</strong> {{ $registration->match_notes }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="ml-6 text-right">
                                            <p class="text-sm text-gray-500">Registered on</p>
                                            <p class="text-sm font-medium text-gray-900">{{ $registration->registered_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No registrations</h3>
                            <p class="mt-1 text-sm text-gray-500">You haven't registered for any events yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
