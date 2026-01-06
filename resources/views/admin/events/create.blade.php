<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Event') }}
            </h2>
            <a href="{{ route('admin.events.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Events
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.events.store') }}">
                        @csrf

                        <!-- Basic Information -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <x-input-label for="client_id" :value="__('Client')" />
                                    <select id="client_id" name="client_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">Select a client</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->company_name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="name" :value="__('Event Name')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="event_date" :value="__('Event Date & Time')" />
                                    <x-text-input id="event_date" class="block mt-1 w-full" type="datetime-local" name="event_date" :value="old('event_date')" required />
                                    <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="max_participants" :value="__('Max Participants (Optional)')" />
                                    <x-text-input id="max_participants" class="block mt-1 w-full" type="number" name="max_participants" :value="old('max_participants')" min="1" />
                                    <x-input-error :messages="$errors->get('max_participants')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="venue" :value="__('Venue')" />
                                    <x-text-input id="venue" class="block mt-1 w-full" type="text" name="venue" :value="old('venue')" required />
                                    <x-input-error :messages="$errors->get('venue')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="venue_address" :value="__('Venue Address')" />
                                    <x-text-input id="venue_address" class="block mt-1 w-full" type="text" name="venue_address" :value="old('venue_address')" />
                                    <x-input-error :messages="$errors->get('venue_address')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Registration Fields -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Registration Fields</h3>
                            <p class="text-sm text-gray-600 mb-4">The following fixed fields will be used for all event registrations. These fields cannot be customized.</p>

                            <div id="registration-fields-container" class="space-y-3">
                                <!-- Employee Name Field -->
                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Employee Name</h4>
                                            <p class="text-sm text-gray-600">Text field with autocomplete from roster</p>
                                        </div>
                                        <span class="text-sm text-green-600 font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Required
                                        </span>
                                    </div>
                                </div>

                                <!-- Department Field -->
                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Department</h4>
                                            <p class="text-sm text-gray-600">Dropdown with 16 fixed departments (FRS, FIN, OPS, MKT, WHS, ECOM, HR, IT, OBF, GM, OFO, PP, PFO, Government, Wholesale, CS)</p>
                                        </div>
                                        <span class="text-sm text-green-600 font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Required
                                        </span>
                                    </div>
                                </div>

                                <!-- Description Field -->
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Description</h4>
                                            <p class="text-sm text-gray-600">Text field for additional information</p>
                                        </div>
                                        <span class="text-sm text-blue-600 font-medium">
                                            <i class="fas fa-info-circle mr-1"></i>Optional
                                        </span>
                                    </div>
                                </div>

                                <!-- Gender Field -->
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Gender</h4>
                                            <p class="text-sm text-gray-600">Dropdown (Male/Female or Laki-laki/Perempuan)</p>
                                        </div>
                                        <span class="text-sm text-blue-600 font-medium">
                                            <i class="fas fa-info-circle mr-1"></i>Optional
                                        </span>
                                    </div>
                                </div>

                                <!-- Group Field -->
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Group</h4>
                                            <p class="text-sm text-gray-600">Text field for group/team assignment</p>
                                        </div>
                                        <span class="text-sm text-blue-600 font-medium">
                                            <i class="fas fa-info-circle mr-1"></i>Optional
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                                    <strong>Note:</strong> These fields are fixed and cannot be customized. All events will use the same registration form structure.
                                </p>
                            </div>

                            <x-input-error :messages="$errors->get('registration_fields')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('admin.events.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-4">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ __('Create Event') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Registration fields are now fixed - no custom field management needed
    </script>
</x-app-layout>
