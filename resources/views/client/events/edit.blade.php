<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:p-8 text-text-dark">
                    <form method="POST" action="{{ route('client.events.update', $event) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Sections with border -->
                        <div class="divide-y divide-gray-200">

                            <!-- Basic Information -->
                            <div class="py-8">
                                <h3 class="text-xl font-semibold mb-4">Event Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="md:col-span-2">
                                        <x-input-label for="name" :value="__('Event Name')" />
                                        <x-text-input id="name" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="name" :value="old('name', $event->name)" required autofocus />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="description" :value="__('Description')" />
                                        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm">{{ old('description', $event->description) }}</textarea>
                                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="event_date" :value="__('Event Date & Time')" />
                                        <x-text-input id="event_date" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="event_date" :value="old('event_date', $event->event_date->format('Y-m-d\TH:i'))" required />
                                        <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="max_participants" :value="__('Max Participants (Optional)')" />
                                        <x-text-input id="max_participants" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="number" name="max_participants" :value="old('max_participants', $event->max_participants)" min="1" />
                                        <x-input-error :messages="$errors->get('max_participants')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="venue" :value="__('Venue')" />
                                        <x-text-input id="venue" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="venue" :value="old('venue', $event->venue)" required />
                                        <x-input-error :messages="$errors->get('venue')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="venue_address" :value="__('Venue Address')" />
                                        <x-text-input id="venue_address" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="venue_address" :value="old('venue_address', $event->venue_address)" />
                                        <x-input-error :messages="$errors->get('venue_address')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Registration Settings -->
                            <div class="py-8">
                                <h3 class="text-xl font-semibold mb-4">Registration Settings</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="registration_start" :value="__('Registration Start (Optional)')" />
                                        <x-text-input id="registration_start" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="registration_start" :value="old('registration_start', $event->registration_start ? $event->registration_start->format('Y-m-d\TH:i') : '')" />
                                        <x-input-error :messages="$errors->get('registration_start')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="registration_end" :value="__('Registration End (Optional)')" />
                                        <x-text-input id="registration_end" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="registration_end" :value="old('registration_end', $event->registration_end ? $event->registration_end->format('Y-m-d\TH:i') : '')" />
                                        <x-input-error :messages="$errors->get('registration_end')" class="mt-2" />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="instructions" :value="__('Instructions for Participants')" />
                                        <textarea id="instructions" name="instructions" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm" placeholder="Any special instructions or requirements for participants...">{{ old('instructions', $event->instructions) }}</textarea>
                                        <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Registration Fields -->
                            <div class="py-8">
                                <h3 class="text-xl font-semibold mb-2">Registration Fields</h3>
                                <p class="text-sm text-text-light mb-4">Define the fields that participants need to fill during registration.</p>

                                <div class="space-y-4">
                                    <!-- Static Fields -->
                                    <div class="flex items-center bg-gray-100 p-3 rounded-lg border">
                                        <div class="w-1/3">
                                            <label class="text-sm font-medium">Full Name</label>
                                        </div>
                                        <div class="w-1/3">
                                            <span class="text-sm text-text-light">Text (Required)</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center bg-gray-100 p-3 rounded-lg border">
                                        <div class="w-1/3">
                                            <label class="text-sm font-medium">Email</label>
                                        </div>
                                        <div class="w-1/3">
                                            <span class="text-sm text-text-light">Email (Required)</span>
                                        </div>
                                    </div>

                                    <!-- Hidden inputs for required fields -->
                                    <input type="hidden" name="registration_fields[0][name]" value="name">
                                    <input type="hidden" name="registration_fields[0][type]" value="text">
                                    <input type="hidden" name="registration_fields[1][name]" value="email">
                                    <input type="hidden" name="registration_fields[1][type]" value="email">

                                    <!-- Dynamic Fields Container -->
                                    <div id="dynamic-fields-container" class="space-y-3"></div>

                                    <div class="mt-4">
                                        <button type="button" id="add-field-button" class="text-sm bg-gray-200 hover:bg-gray-300 text-text-dark font-bold py-2 px-4 rounded-lg shadow-sm transition-colors">
                                            {{ __('Add Field') }}
                                        </button>
                                    </div>
                                </div>

                                <x-input-error :messages="$errors->get('registration_fields')" class="mt-2" />
                                <x-input-error :messages="$errors->get('registration_fields.*')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-8">
                            <a href="{{ route('client.events.show', $event) }}" class="text-sm bg-gray-300 hover:bg-gray-400 text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors mr-4">
                                Cancel
                            </a>
                            <button type="submit" class="text-sm bg-primary hover:bg-primary-dark text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                {{ __('Update Event') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('dynamic-fields-container');
            const addButton = document.getElementById('add-field-button');
            let fieldIndex = 2; // Start after name and email

            const existingFields = @json(old('registration_fields', $event->registration_fields ?? []));

            // Filter out name and email as they are static
            const customFields = existingFields.filter(field => typeof field === 'object' && field.name !== 'name' && field.name !== 'email');

            customFields.forEach(field => {
                if (field.name) { // Ensure field is valid
                    createFieldRow(field.name, field.type);
                }
            });

            addButton.addEventListener('click', () => {
                createFieldRow();
            });

            function createFieldRow(name = '', type = 'text') {
                const fieldRow = document.createElement('div');
                fieldRow.classList.add('flex', 'items-center', 'space-x-3');

                fieldRow.innerHTML = '
                    <div class="w-1/3">
                        <input type="text" name="registration_fields[' + fieldIndex + '][name]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-dark focus:ring-primary-dark" placeholder="Field Name" value="' + name + '" required />
                    </div>
                    <div class="w-1/3">
                        <select name="registration_fields[' + fieldIndex + '][type]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-dark focus:ring-primary-dark">
                            <option value="text" ' + (type === 'text' ? 'selected' : '') + '>Text</option>
                            <option value="number" ' + (type === 'number' ? 'selected' : '') + '>Number</option>
                            <option value="date" ' + (type === 'date' ? 'selected' : '') + '>Date</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" class="remove-field-button text-sm bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-3 rounded-lg shadow-md transition-colors">Remove</button>
                    </div>
                ';

                container.appendChild(fieldRow);
                fieldIndex++;

                fieldRow.querySelector('.remove-field-button').addEventListener('click', () => {
                    fieldRow.remove();
                });
            }
        });
    </script>
    @endpush
</x-app-layout>