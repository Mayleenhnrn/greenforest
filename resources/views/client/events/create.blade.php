<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">Create New Event</h2>
                    <p class="text-gray-600">Fill in the details to create your event</p>
                </div>
                <a href="{{ route('client.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Events
                </a>
            </div>

            <!-- Alert Messages -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <strong>Please fix the following errors:</strong>
                    </div>
                    <ul class="mt-2 ml-6 list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                <div class="bg-white rounded-lg p-6 border border-yellow-200">
                    <form method="POST" action="{{ route('client.events.store') }}">
                        @csrf

                        <!-- Sections with border -->
                        <div class="divide-y divide-gray-200">

                            <!-- Basic Information -->
                            <div class="py-8">
                                <h3 class="text-xl font-semibold mb-4">Event Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="md:col-span-2">
                                        <x-input-label for="name" :value="__('Event Name')" />
                                        <x-text-input id="name" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="name" :value="old('name')" required autofocus />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="description" :value="__('Description')" />
                                        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm">{{ old('description') }}</textarea>
                                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="event_date" :value="__('Event Date & Time')" />
                                        <x-text-input id="event_date" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="event_date" :value="old('event_date')" required />
                                        <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="max_participants" :value="__('Max Participants (Optional)')" />
                                        <x-text-input id="max_participants" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="number" name="max_participants" :value="old('max_participants')" min="1" />
                                        <x-input-error :messages="$errors->get('max_participants')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="venue" :value="__('Venue')" />
                                        <x-text-input id="venue" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="venue" :value="old('venue')" required />
                                        <x-input-error :messages="$errors->get('venue')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="venue_address" :value="__('Venue Address')" />
                                        <x-text-input id="venue_address" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="text" name="venue_address" :value="old('venue_address')" />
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
                                        <x-text-input id="registration_start" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="registration_start" :value="old('registration_start')" />
                                        <x-input-error :messages="$errors->get('registration_start')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="registration_end" :value="__('Registration End (Optional)')" />
                                        <x-text-input id="registration_end" class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark" type="datetime-local" name="registration_end" :value="old('registration_end')" />
                                        <x-input-error :messages="$errors->get('registration_end')" class="mt-2" />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="instructions" :value="__('Instructions for Participants')" />
                                        <textarea id="instructions" name="instructions" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm" placeholder="Any special instructions or requirements for participants...">{{ old('instructions') }}</textarea>
                                        <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Registration Fields -->
                            <div class="py-8">
                                <h3 class="text-xl font-semibold mb-2">Registration Fields</h3>
                                <p class="text-sm text-text-light mb-4">The following fixed fields will be used for all event registrations. These fields cannot be customized.</p>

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
                        </div>

                        <div class="flex items-center justify-end pt-8">
                            <a href="{{ route('client.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-medium transition-all mr-4">
                                <i class="fas fa-times mr-2"></i>
                                Cancel
                            </a>
                            <button type="submit" id="submitBtn" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-lg font-semibold text-sm text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                                <i class="fas fa-plus mr-2"></i>
                                <span id="submitText">Create Event</span>
                                <i class="fas fa-spinner fa-spin ml-2 hidden" id="submitSpinner"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('eventForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitSpinner = document.getElementById('submitSpinner');

            // Reset button state on page load (in case of validation errors)
            function resetButtonState() {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    if (submitText) submitText.textContent = 'Create Event';
                    if (submitSpinner) submitSpinner.classList.add('hidden');
                }
            }

            // Initialize button state
            resetButtonState();

            // Form submission handling
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Basic validation first
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.classList.add('border-red-500');
                        } else {
                            field.classList.remove('border-red-500');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                        return false;
                    }

                    // Only show loading state if validation passes
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        if (submitText) submitText.textContent = 'Creating...';
                        if (submitSpinner) submitSpinner.classList.remove('hidden');
                    }

                    // Set a timeout to reset button state in case something goes wrong
                    setTimeout(function() {
                        resetButtonState();
                    }, 10000); // Reset after 10 seconds as fallback
                });
            }

            // Handle page visibility change (when user navigates back)
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    resetButtonState();
                }
            });

            // Handle beforeunload to reset state
            window.addEventListener('beforeunload', function() {
                resetButtonState();
            });

            // Registration fields are now fixed - no custom field management needed
        });
    </script>
</x-app-layout>