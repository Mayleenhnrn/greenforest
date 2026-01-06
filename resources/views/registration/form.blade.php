<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register for {{ $event->name }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Select2 for searchable dropdowns -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100 text-text-dark">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-primary shadow-md">
            <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-bold text-text-dark">{{ $event->name }}</h1>
                <p class="mt-2 text-lg text-text-dark/80">{{ $event->venue }} • {{ $event->event_date->format('F d, Y \a\t g:i A') }}</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-6 rounded-md mb-6 shadow-md" role="alert">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="font-bold text-lg">Registration Successful!</h3>
                                <p class="mt-2">{{ session('success') }}</p>

                                @if(session('participant'))
                                    <div class="mt-4 p-4 bg-white rounded-lg border border-green-200">
                                        <h4 class="font-semibold text-gray-900 mb-3">Your Registration Details</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                            <div>
                                                <span class="text-gray-600">Name:</span>
                                                <span class="ml-2 font-medium text-gray-900">{{ session('participant')->name }}</span>
                                            </div>
                                            @if(session('participant')->department)
                                            <div>
                                                <span class="text-gray-600">Department:</span>
                                                <span class="ml-2 font-medium text-gray-900">{{ session('participant')->department }}</span>
                                            </div>
                                            @endif
                                            @if(session('participant')->sport_category)
                                            <div>
                                                <span class="text-gray-600">Sport Category:</span>
                                                <span class="ml-2 font-medium text-gray-900">{{ session('participant')->sport_category }}</span>
                                            </div>
                                            @endif
                                            <div>
                                                <span class="text-gray-600">Status:</span>
                                                <span class="ml-2 font-medium text-green-600">{{ ucfirst(str_replace('_', ' ', session('participant')->status)) }}</span>
                                            </div>
                                        </div>

                                        @if(session('participant')->status === 'matched_activated' && session('participant')->qr_code_path)
                                            <div class="mt-6 pt-6 border-t border-green-200">
                                                <h4 class="font-semibold text-gray-900 mb-3 text-center">Your Event Ticket QR Code</h4>
                                                <div class="flex flex-col items-center">
                                                    <div class="bg-white p-4 rounded-lg border-2 border-gray-300 shadow-sm">
                                                        <img src="{{ Storage::url(session('participant')->qr_code_path) }}"
                                                             alt="QR Code"
                                                             class="w-64 h-64">
                                                    </div>
                                                    <p class="mt-3 text-sm text-gray-600 text-center max-w-md">
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                        Save this QR code or show it at the event entrance for check-in.
                                                    </p>
                                                    <div class="mt-4 flex gap-3">
                                                        <a href="{{ session('participant')->getTicketUrl() }}"
                                                           target="_blank"
                                                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                                                            <i class="fas fa-ticket-alt mr-2"></i>
                                                            View Full Ticket
                                                        </a>
                                                        <a href="{{ Storage::url(session('participant')->qr_code_path) }}"
                                                           download="ticket-qr-{{ session('participant')->id }}.png"
                                                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                                                            <i class="fas fa-download mr-2"></i>
                                                            Download QR Code
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif(session('participant')->status === 'pending')
                                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                                <p class="text-sm text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Your registration is pending verification. You will receive your ticket QR code via email once approved.
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6 shadow-md" role="alert">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="font-bold text-lg">Registration Error</h3>
                                <p class="mt-2">{{ session('error') }}</p>

                                @if(session('match_notes'))
                                    <div class="mt-3 p-3 bg-red-50 rounded border border-red-200">
                                        <p class="text-sm font-medium">Details:</p>
                                        <p class="text-sm mt-1">{{ session('match_notes') }}</p>
                                    </div>
                                @endif

                                @if(session('existing_participant'))
                                    <div class="mt-3">
                                        <p class="text-sm">Your registration status:
                                            <span class="font-medium">{{ ucfirst(str_replace('_', ' ', session('existing_participant')->status)) }}</span>
                                        </p>
                                        @if(session('existing_participant')->status === 'matched_activated')
                                            <a href="{{ session('existing_participant')->getTicketUrl() }}" target="_blank" class="inline-block mt-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                View Your Ticket
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 sm:p-8">
                        @if($event->description)
                            <div class="mb-6 pb-6 border-b border-gray-200">
                                <h2 class="text-xl font-semibold text-text-dark mb-2">About This Event</h2>
                                <p class="text-text-light">{{ $event->description }}</p>
                            </div>
                        @endif

                        @if($event->instructions)
                            <div class="mb-6 p-4 bg-primary/20 border-l-4 border-primary rounded-md">
                                <h3 class="text-md font-semibold text-text-dark mb-2">Important Instructions</h3>
                                <p class="text-text-dark/80 text-sm">{{ $event->instructions }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.store', $event->slug) }}" id="registrationForm">
                            @csrf

                            <h2 class="text-xl font-semibold text-text-dark mb-4">On-Site Re-Registration (Daftar Ulang)</h2>
                            <p class="text-sm text-text-light mb-6">Please search for your name from the roster. Your information will be auto-filled from our participant database.</p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($event->registration_fields as $field)
                                    @php
                                        $fieldName = $field['name'];
                                        $fieldType = $field['type'];
                                        $fieldLabel = $field['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
                                        $isRequired = in_array($fieldName, ['name', 'department']) || ($field['is_required'] ?? false);
                                        $fieldOptions = $field['options'] ?? [];
                                    @endphp
                                    <div class="{{ in_array($fieldType, ['textarea']) ? 'md:col-span-2' : '' }}">
                                        <label for="{{ $fieldName }}" class="block text-sm font-medium text-text-dark">
                                            {{ $fieldLabel }}
                                            @if($isRequired)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>
                                        @if($fieldType === 'textarea')
                                            <textarea
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                rows="3"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-dark focus:border-primary-dark">{{ old($fieldName) }}</textarea>
                                        @elseif($fieldName === 'name' && !empty($rosterNames))
                                            {{-- Name field as dropdown when roster data is available --}}
                                            <select
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                {{ $isRequired ? 'required' : '' }}
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-dark focus:border-primary-dark">
                                                <option value="">Select Your Name from Roster</option>
                                                @foreach($rosterNames as $rosterName)
                                                    <option value="{{ $rosterName }}" {{ old($fieldName) === $rosterName ? 'selected' : '' }}>
                                                        {{ $rosterName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <p class="mt-1 text-xs text-gray-500">
                                                Can't find your name? Please contact the event organizer.
                                            </p>
                                        @elseif($fieldName === 'sport_category')
                                            {{-- Sport Category - REQUIRED dropdown for participant to select --}}
                                            <select
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                required
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-dark focus:border-primary-dark">
                                                <option value="">Select Sport Category</option>
                                                <option value="Badminton" {{ old($fieldName) === 'Badminton' ? 'selected' : '' }}>Badminton</option>
                                                <option value="Tenis Meja" {{ old($fieldName) === 'Tenis Meja' ? 'selected' : '' }}>Tenis Meja (Table Tennis)</option>
                                                <option value="Running" {{ old($fieldName) === 'Running' ? 'selected' : '' }}>Running</option>
                                                <option value="No Activity" {{ old($fieldName) === 'No Activity' ? 'selected' : '' }}>No Activity</option>
                                            </select>
                                            <p class="mt-1 text-xs text-gray-500">
                                                <i class="fas fa-info-circle"></i> Please select which sport you want to compete in. This cannot be changed after registration.
                                            </p>
                                        @elseif($fieldName === 'email' || $fieldName === 'phone')
                                            {{-- Email and Phone are NOT required for re-registration - skip these fields --}}
                                            @continue
                                        @elseif($fieldName === 'department' || $fieldName === 'gender' || $fieldName === 'description' || $fieldName === 'group')
                                            {{-- Department, Gender, Description, Group - Read-only, auto-populated from roster --}}
                                            <input
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                type="text"
                                                value="{{ old($fieldName) }}"
                                                readonly
                                                {{ $isRequired ? 'required' : '' }}
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed"
                                                placeholder="Will be auto-filled from roster">
                                            <p class="mt-1 text-xs text-gray-500">
                                                <i class="fas fa-info-circle"></i> Auto-filled from roster
                                            </p>
                                        @elseif($fieldType === 'select')
                                            {{-- Other select fields --}}
                                            <select
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                {{ $isRequired ? 'required' : '' }}
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-dark focus:border-primary-dark">
                                                <option value="">Select {{ $fieldLabel }}</option>
                                                @foreach($fieldOptions as $option)
                                                    <option value="{{ $option }}" {{ old($fieldName) === $option ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            {{-- Regular input fields --}}
                                            <input
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                type="{{ $fieldType }}"
                                                value="{{ old($fieldName) }}"
                                                {{ $isRequired ? 'required' : '' }}
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-dark focus:border-primary-dark">
                                        @endif
                                        @error($fieldName)
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8">
                                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-text-dark bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-dark">
                                    Complete Re-Registration
                                </button>
                            </div>

                            <div class="mt-4 text-center">
                                <p class="text-xs text-text-light">
                                    By completing re-registration, you confirm that your information is correct.
                                    Your QR code will be generated immediately after submission.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t mt-auto">
            <div class="max-w-4xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-text-light">
                    Powered by Event Management System
                </p>
            </div>
        </footer>
    </div>

    <!-- Select2 Initialization and Auto-populate Logic -->
    <script>
        $(document).ready(function() {
            // Initialize Select2 for name field if it's a dropdown
            if ($('#name').is('select')) {
                $('#name').select2({
                    placeholder: 'Type to search for your name...',
                    allowClear: true,
                    width: '100%',
                    theme: 'default',
                    language: {
                        noResults: function() {
                            return "No names found. Please contact the event organizer if your name is not in the roster.";
                        }
                    }
                });

                // Auto-populate fields when name is selected
                $('#name').on('change', function() {
                    const selectedName = $(this).val();

                    if (!selectedName) {
                        // Clear all fields if name is cleared
                        clearFormFields();
                        return;
                    }

                    // Show loading state
                    showLoadingState();

                    // Fetch roster data via AJAX
                    fetch('{{ route("register.roster-data", $event->slug) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            name: selectedName
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.found) {
                            if (data.already_registered) {
                                // User already registered, show ticket link
                                hideLoadingState();
                                if (confirm('✅ ' + data.message + '\n\nClick OK to view your ticket now.')) {
                                    window.location.href = data.ticket_url;
                                }
                            } else {
                                // Populate form fields with roster data
                                populateFormFields(data.data);
                                hideLoadingState();
                            }
                        } else {
                            alert('❌ ' + data.message);
                            clearFormFields();
                            hideLoadingState();
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching roster data:', error);
                        alert('Failed to fetch participant data. Please try again.');
                        hideLoadingState();
                    });
                });
            }

            function populateFormFields(data) {
                // Populate read-only fields from roster data
                // Email and phone are NOT populated - not collected during re-registration
                if (data.department) $('#department').val(data.department);
                if (data.description) $('#description').val(data.description);
                if (data.gender) $('#gender').val(data.gender);
                if (data.group) $('#group').val(data.group);
                if (data.team_name) $('#team_name').val(data.team_name);
                // Sport category is NOT auto-filled - participant must select it themselves

                // Show success message
                showSuccessMessage('✅ Your information has been loaded from the roster! Please select your sport category.');
            }

            function clearFormFields() {
                // Clear all auto-populated fields
                // Email and phone fields don't exist in the form
                $('#department').val('');
                $('#description').val('');
                $('#gender').val('');
                $('#group').val('');
                $('#team_name').val('');
                // Sport category is reset to empty (participant must select)
                $('#sport_category').val('');
            }

            function showLoadingState() {
                $('#registrationForm').css('opacity', '0.6');
                $('#registrationForm button[type="submit"]').prop('disabled', true).text('Loading...');
            }

            function hideLoadingState() {
                $('#registrationForm').css('opacity', '1');
                $('#registrationForm button[type="submit"]').prop('disabled', false).text('Complete Re-Registration');
            }

            function showSuccessMessage(message) {
                // Create a temporary success message
                const messageDiv = $('<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-4" role="alert">' +
                    '<p class="font-medium">' + message + '</p>' +
                    '</div>');

                $('#registrationForm').prepend(messageDiv);

                // Remove after 5 seconds
                setTimeout(function() {
                    messageDiv.fadeOut(function() {
                        $(this).remove();
                    });
                }, 5000);
            }

            // Initialize Select2 for department field
            if ($('#department').is('select')) {
                $('#department').select2({
                    placeholder: 'Select Department',
                    allowClear: !$('#department').prop('required'),
                    width: '100%',
                    theme: 'default'
                });
            }

            // Initialize Select2 for gender field
            if ($('#gender').is('select')) {
                $('#gender').select2({
                    placeholder: 'Select Gender',
                    allowClear: !$('#gender').prop('required'),
                    width: '100%',
                    theme: 'default',
                    minimumResultsForSearch: -1 // Disable search for gender (only 2-4 options)
                });
            }

            // Initialize Select2 for sport_category field
            if ($('#sport_category').is('select')) {
                $('#sport_category').select2({
                    placeholder: 'Select Sport Category',
                    allowClear: !$('#sport_category').prop('required'),
                    width: '100%',
                    theme: 'default',
                    minimumResultsForSearch: -1 // Disable search for sport category (only 3 options)
                });
            }

            // Initialize Select2 for description field
            if ($('#description').is('select')) {
                $('#description').select2({
                    placeholder: 'Select Description',
                    allowClear: !$('#description').prop('required'),
                    width: '100%',
                    theme: 'default',
                    minimumResultsForSearch: -1 // Disable search for description (only 3 options)
                });
            }

            // Initialize Select2 for all other select fields (custom selects)
            $('select:not(#name):not(#department):not(#gender):not(#sport_category):not(#description)').each(function() {
                $(this).select2({
                    placeholder: 'Select ' + $(this).prev('label').text().replace('*', '').trim(),
                    allowClear: !$(this).prop('required'),
                    width: '100%',
                    theme: 'default'
                });
            });

            // Apply custom styling after Select2 initialization
            setTimeout(function() {
                applySelect2Styling();
            }, 100);

            // Function to apply custom styling
            function applySelect2Styling() {
                $('.select2-container--default .select2-selection--single').css({
                    'height': '42px',
                    'border': '1px solid #d1d5db',
                    'border-radius': '6px',
                    'padding': '8px 12px'
                });

                $('.select2-container--default .select2-selection--single .select2-selection__rendered').css({
                    'line-height': '26px',
                    'color': '#374151'
                });

                $('.select2-container--default .select2-selection--single .select2-selection__arrow').css({
                    'height': '40px'
                });
            }

            // Re-apply styling on focus
            $(document).on('focus', '.select2-container', function() {
                applySelect2Styling();
            });
        });
    </script>

    <style>
        /* Custom Select2 styling to match the yellow theme */
        .select2-container--default .select2-selection--single {
            height: 42px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            padding: 8px 12px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 26px !important;
            color: #374151 !important;
            padding-left: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #D4AF37 !important;
            box-shadow: 0 0 0 1px #D4AF37 !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #F6EAA5 !important;
            color: #374151 !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            padding: 8px !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #D4AF37 !important;
            outline: none !important;
            box-shadow: 0 0 0 1px #D4AF37 !important;
        }

        .select2-dropdown {
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        }

        /* Ensure Select2 containers match the width of their parent */
        .select2-container {
            width: 100% !important;
        }

        /* Match regular input field styling */
        .select2-container--default .select2-selection--single {
            background-color: white !important;
        }
    </style>
</body>
</html>