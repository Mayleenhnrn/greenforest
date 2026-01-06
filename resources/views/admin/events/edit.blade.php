<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Event') }}
            </h2>
            <a href="{{ route('admin.events.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Events
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.events.update', $event) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Basic Information -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <x-input-label for="client_id" :value="__('Client')" />
                                    <select id="client_id" name="client_id"
                                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id', $event->client_id) == $client->id ? 'selected' : '' }}>
                                                {{ $client->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="name" :value="__('Event Name')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                        :value="old('name', $event->name)" required />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <textarea id="description" name="description" rows="3"
                                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $event->description) }}</textarea>
                                </div>

                                <div>
                                    <x-input-label for="event_date" :value="__('Event Date & Time')" />
                                    <x-text-input id="event_date" class="block mt-1 w-full" type="datetime-local"
                                        name="event_date" :value="old('event_date', $event->event_date->format('Y-m-d\TH:i'))" required />
                                </div>

                                <div>
                                    <x-input-label for="venue" :value="__('Venue')" />
                                    <x-text-input id="venue" class="block mt-1 w-full" type="text" name="venue"
                                        :value="old('venue', $event->venue)" required />
                                </div>
                            </div>
                        </div>

                        <!-- Registration Fields -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Registration Fields</h3>
                                <a href="{{ route('admin.events.template', $event) }}"
                                    class="text-sm bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Download
                                    Template</a>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Select the fields that participants need to fill. The
                                template will be generated based on these fields.</p>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @php
                                    $availableFields = [
                                        'name' => 'Full Name',
                                        'email' => 'Email Address',
                                        'phone' => 'Phone Number',
                                        'company' => 'Company',
                                        'birth_date' => 'Birth Date',
                                        'category' => 'Category',
                                        'notes' => 'Notes'
                                    ];
                                    $selectedFields = old('registration_fields', $event->registration_fields);
                                @endphp

                                @foreach($availableFields as $field => $label)
                                    <div class="flex items-center">
                                        <input id="field_{{ $field }}" name="registration_fields[]" type="checkbox"
                                            value="{{ $field }}" {{ in_array($field, $selectedFields) ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="field_{{ $field }}"
                                            class="ml-2 block text-sm text-gray-900">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Settings</h3>
                            <div class="flex space-x-8">
                                <div class="flex items-center">
                                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ $event->is_active ? 'checked' : '' }}
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="is_active" class="ml-2 block text-sm text-gray-900">Active Event</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="allow_registration" name="allow_registration" type="checkbox" value="1"
                                        {{ $event->allow_registration ? 'checked' : '' }}
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="allow_registration" class="ml-2 block text-sm text-gray-900">Allow
                                        Registration</label>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('admin.events.index') }}"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-4">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ __('Update Event') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>