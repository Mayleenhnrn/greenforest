<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Guest Registration: ') . $event->name }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('admin.events.show', $event) }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Event
                </a>
                <a href="{{ route('admin.events.index') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                    All Events
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Event Information Card -->
            <div class="bg-gradient-to-r from-yellow-100 to-amber-50 rounded-lg p-6 mb-6 border border-yellow-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-alt text-yellow-600 text-2xl"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $event->name }}</h3>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2 text-yellow-500"></i>
                                <span>{{ $event->event_date->format('l, F j, Y \a\t g:i A') }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-yellow-500"></i>
                                <span>{{ $event->venue }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-building mr-2 text-yellow-500"></i>
                                <span>{{ $event->client->company_name }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user-shield mr-2 text-yellow-500"></i>
                                <span class="text-blue-600 font-medium">Superadmin Registration</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Registration Status Override -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-green-800 mb-1">
                            <i class="fas fa-check-circle mr-1"></i>
                            Registration Always Available for Superadmin
                        </h4>
                        <p class="text-sm text-green-700">
                            As a superadmin, you can register participants regardless of the event's registration status, time restrictions, or capacity limits.
                            This form bypasses all registration controls and immediately activates participants.
                        </p>
                        <div class="mt-2 text-xs text-green-600">
                            @if(!$event->allow_registration)
                                <span class="inline-flex items-center px-2 py-1 rounded-full bg-red-100 text-red-800 mr-2">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Public Registration: Disabled
                                </span>
                            @elseif(!$event->isRegistrationOpenWithManualControl())
                                <span class="inline-flex items-center px-2 py-1 rounded-full bg-red-100 text-red-800 mr-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    Public Registration: Closed
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-800 mr-2">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Public Registration: Open
                                </span>
                            @endif
                            <span class="inline-flex items-center px-2 py-1 rounded-full bg-blue-100 text-blue-800">
                                <i class="fas fa-user-shield mr-1"></i>
                                Admin Access: Always Available
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                            @if(session('participant'))
                                <div class="mt-3 p-3 bg-green-50 rounded border">
                                    <p class="text-sm font-medium">Registration Details:</p>
                                    <ul class="text-sm mt-1 space-y-1">
                                        <li><strong>Name:</strong> {{ session('participant')->name }}</li>
                                        <li><strong>Email:</strong> {{ session('participant')->email }}</li>
                                        <li><strong>Status:</strong> <span class="text-green-600">Activated</span></li>
                                        @if(session('participant')->ticket_token)
                                            <li><strong>Ticket:</strong> 
                                                <a href="{{ session('participant')->getTicketUrl() }}" target="_blank" class="text-blue-600 hover:text-blue-800 underline">
                                                    View Ticket <i class="fas fa-external-link-alt ml-1"></i>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Guest Registration Form</h3>
                        <p class="text-sm text-gray-600">
                            Register a guest participant for this event. This registration will bypass all time restrictions and automatically activate the participant.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.events.register.store', $event) }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($event->registration_fields as $field)
                                @php
                                    $fieldName = $field['name'];
                                    $fieldType = $field['type'];
                                    $fieldLabel = $field['label'] ?? ucwords(str_replace('_', ' ', $fieldName));
                                    $isRequired = $field['is_required'] ?? in_array($fieldName, ['name', 'email', 'division']);
                                    $fieldOptions = $field['options'] ?? [];
                                    

                                @endphp

                                <div class="{{ $fieldType === 'textarea' ? 'md:col-span-2' : '' }}">
                                    <x-input-label for="{{ $fieldName }}" :value="$fieldLabel . ($isRequired ? ' *' : '')" />
                                    
                                    @if($fieldType === 'select')
                                        <select id="{{ $fieldName }}" name="{{ $fieldName }}" 
                                                class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" 
                                                {{ $isRequired ? 'required' : '' }}>
                                            <option value="">Select {{ $fieldLabel }}</option>
                                            @foreach($fieldOptions as $option)
                                                <option value="{{ $option }}" {{ old($fieldName) == $option ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @elseif($fieldType === 'textarea')
                                        <textarea id="{{ $fieldName }}" name="{{ $fieldName }}" rows="3"
                                                  class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                                  {{ $isRequired ? 'required' : '' }}>{{ old($fieldName) }}</textarea>
                                    @else
                                        <x-text-input id="{{ $fieldName }}" class="block mt-1 w-full" 
                                                      type="{{ $fieldType }}" name="{{ $fieldName }}" 
                                                      :value="old($fieldName)" 
                                                      {{ $isRequired ? 'required' : '' }} />
                                    @endif
                                    
                                    <x-input-error :messages="$errors->get($fieldName)" class="mt-2" />
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-info-circle mr-1 text-blue-500"></i>
                                Fields marked with * are required
                            </div>
                            <div class="flex space-x-3">
                                <a href="{{ route('admin.events.show', $event) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <x-primary-button class="bg-yellow-500 hover:bg-yellow-600">
                                    <i class="fas fa-user-plus mr-2"></i>
                                    {{ __('Register Guest') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-lightbulb text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 mb-1">Registration Notes</h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Guest registrations bypass all time restrictions and registration status checks</li>
                            <li>• Participants registered by admin are automatically activated and can receive tickets</li>
                            <li>• The system will attempt to match the participant with existing roster data if available</li>
                            <li>• QR codes and tickets are generated immediately upon successful registration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
