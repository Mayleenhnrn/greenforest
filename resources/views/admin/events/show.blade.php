<x-app-layout>
    <x-slot name="header">
        <x-app-header role="superadmin" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-superadmin active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        {{ $event->name }}
                    </h2>
                    <p class="text-gray-600">Event Details & Management</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all shadow-md hover:shadow-lg" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Events
                    </a>
                    <a href="{{ route('admin.events.register', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl" style="color: #1f2937;">
                        <i class="fas fa-user-plus mr-2"></i>
                        Guest Registration
                    </a>
                    <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border-2 border-accent rounded-lg font-semibold text-sm text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Event
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Event Info Banner -->
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 rounded-2xl p-6 mb-8 shadow-xl">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-calendar-alt text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Event Date</p>
                            <p class="text-lg font-bold" style="color: #111827;">{{ $event->event_date->format('d M Y') }}</p>
                            <p class="text-sm" style="color: #1f2937;">{{ $event->event_date->format('H:i') }} WIB</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-map-marker-alt text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Venue</p>
                            <p class="text-lg font-bold" style="color: #111827;">{{ $event->venue }}</p>
                            @if($event->venue_address)
                                <p class="text-sm" style="color: #1f2937;">{{ Str::limit($event->venue_address, 40) }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-building text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Client</p>
                            <p class="text-lg font-bold" style="color: #111827;">{{ $event->client->company_name }}</p>
                            <p class="text-sm" style="color: #1f2937;">{{ $event->client->contact_person }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <!-- Event Information Card -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Description Card -->
                    @if($event->description)
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-align-left text-gray-600 mr-3"></i>
                            Description
                        </h3>
                        <div class="bg-white p-4 rounded-lg border border-yellow-200">
                            <p class="text-gray-700 leading-relaxed">{{ $event->description }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Instructions Card -->
                    @if($event->instructions)
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-clipboard-list text-gray-600 mr-3"></i>
                            Instructions for Participants
                        </h3>
                        <div class="bg-white p-4 rounded-lg border border-yellow-200">
                            <p class="text-gray-700 leading-relaxed">{{ $event->instructions }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions Card -->
                    <div class="bg-white rounded-xl p-6 shadow-xl border border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-full p-2 mr-3 shadow-md">
                                <i class="fas fa-bolt" style="color: #1f2937;"></i>
                            </div>
                            Quick Actions
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('admin.events.participants.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-users text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">Participants</p>
                                        <p class="text-sm" style="color: #374151;">Manage roster</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.checkins.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-history text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">Check-in History</p>
                                        <p class="text-sm" style="color: #374151;">View attendance</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('scanner.index') }}?event_id={{ $event->id }}" class="group relative overflow-hidden bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-qrcode text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">QR Scanner</p>
                                        <p class="text-sm" style="color: #374151;">Scan tickets</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('register.show', $event->slug) }}" target="_blank" class="group relative overflow-hidden bg-gradient-to-br from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-external-link-alt text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">Public Page</p>
                                        <p class="text-sm" style="color: #374151;">View registration</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Event Status & Controls -->
                <div class="space-y-6">
                    <!-- Event Status & Controls Card -->
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-cog text-gray-600 mr-3"></i>
                            Event Status & Controls
                        </h3>
                        <div class="space-y-4">
                            <!-- Event Status -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-gray-700">Event Status</span>
                                    @if($event->is_active)
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                            <i class="fas fa-check-circle mr-1"></i>Active
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                                            <i class="fas fa-times-circle mr-1"></i>Inactive
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-700">Registration Status</span>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        @if($event->isRegistrationOpenWithManualControl()) bg-green-100 text-green-800 border border-green-200
                                        @else bg-red-100 text-red-800 border border-red-200 @endif">
                                        {{ $event->getRegistrationStatusText() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Registration Control -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <h4 class="text-sm font-semibold text-gray-800 mb-3">
                                    <i class="fas fa-sliders-h mr-2"></i>Manual Registration Control
                                </h4>
                                <div class="space-y-2">
                                    <form action="{{ route('admin.events.toggle-registration', $event) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="open">
                                        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-all">
                                            <i class="fas fa-unlock mr-2"></i>Force Open
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.events.toggle-registration', $event) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="close">
                                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-all">
                                            <i class="fas fa-lock mr-2"></i>Force Close
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.events.toggle-registration', $event) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="auto">
                                        <button type="submit" class="w-full bg-gray-500 hover:bg-gray-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-all">
                                            <i class="fas fa-magic mr-2"></i>Auto Control
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Info Card -->
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-info-circle text-gray-600 mr-3"></i>
                            Event Information
                        </h3>

                        <div class="space-y-4">
                            <!-- Date & Time -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-calendar text-gray-600 mr-2"></i>
                                    <h4 class="font-semibold text-gray-800">Date & Time</h4>
                                </div>
                                <p class="text-gray-700 ml-6">{{ $event->event_date->format('l, F j, Y \a\t g:i A') }}</p>
                            </div>

                            <!-- Venue -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-map-marker-alt text-gray-600 mr-2"></i>
                                    <h4 class="font-semibold text-gray-800">Venue</h4>
                                </div>
                                <p class="text-gray-700 ml-6">{{ $event->venue }}</p>
                                @if($event->venue_address)
                                    <p class="text-gray-500 text-sm ml-6">{{ $event->venue_address }}</p>
                                @endif
                            </div>

                            <!-- Client Info -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-building text-gray-600 mr-2"></i>
                                    <h4 class="font-semibold text-gray-800">Client</h4>
                                </div>
                                <p class="text-gray-700 ml-6">{{ $event->client->company_name }}</p>
                                <p class="text-gray-500 text-sm ml-6">{{ $event->client->contact_person }}</p>
                                @if($event->client->email)
                                    <p class="text-gray-500 text-sm ml-6">{{ $event->client->email }}</p>
                                @endif
                            </div>

                            <!-- Registration URL -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-link text-gray-600 mr-2"></i>
                                    <h4 class="font-semibold text-gray-800">Registration URL</h4>
                                </div>
                                <div class="ml-6">
                                    <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg border">
                                        <input type="text"
                                               id="registrationUrl"
                                               value="{{ route('register.show', $event->slug) }}"
                                               readonly
                                               class="flex-1 bg-transparent border-none text-sm text-gray-700 focus:outline-none">
                                        <button onclick="copyRegistrationUrl()"
                                                id="copyBtn"
                                                class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-primary to-secondary border border-accent rounded-lg font-medium text-xs text-text-dark hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-sm hover:shadow-md">
                                            <i class="fas fa-copy mr-1"></i>
                                            <span id="copyText">Copy</span>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Share this URL with participants
                                    </p>
                                </div>
                            </div>

                            <!-- Registration Status -->
                            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-user-plus text-gray-600 mr-2"></i>
                                    <h4 class="font-semibold text-gray-800">Registration</h4>
                                </div>
                                <div class="ml-6">
                                    @if($event->allow_registration)
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-800 border border-green-200">
                                            <i class="fas fa-check mr-1"></i>Open
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-red-100 text-red-800 border border-red-200">
                                            <i class="fas fa-times mr-1"></i>Closed
                                        </span>
                                    @endif
                                </div>
                                @if($event->registration_start)
                                    <p class="text-sm text-gray-500 mt-2 ml-6">
                                        <i class="fas fa-play text-xs mr-1"></i>
                                        Starts: {{ $event->registration_start->format('M d, Y g:i A') }}
                                    </p>
                                @endif
                                @if($event->registration_end)
                                    <p class="text-sm text-gray-500 ml-6">
                                        <i class="fas fa-stop text-xs mr-1"></i>
                                        Ends: {{ $event->registration_end->format('M d, Y g:i A') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        function copyRegistrationUrl() {
            const urlInput = document.getElementById('registrationUrl');
            const copyBtn = document.getElementById('copyBtn');
            const copyText = document.getElementById('copyText');

            // Copy to clipboard
            navigator.clipboard.writeText(urlInput.value).then(function() {
                // Update button to show success
                copyText.textContent = 'Copied!';
                copyBtn.classList.remove('from-primary', 'to-secondary');
                copyBtn.classList.add('from-green-500', 'to-green-600');

                // Reset button after 2 seconds
                setTimeout(function() {
                    copyText.textContent = 'Copy';
                    copyBtn.classList.remove('from-green-500', 'to-green-600');
                    copyBtn.classList.add('from-primary', 'to-secondary');
                }, 2000);
            }, function(err) {
                // Show error state
                copyText.textContent = 'Error';
                copyBtn.classList.remove('from-primary', 'to-secondary');
                copyBtn.classList.add('from-red-500', 'to-red-600');

                // Reset button after 2 seconds
                setTimeout(function() {
                    copyText.textContent = 'Copy';
                    copyBtn.classList.remove('from-red-500', 'to-red-600');
                    copyBtn.classList.add('from-primary', 'to-secondary');
                }, 2000);

                console.error('Could not copy text: ', err);
            });
        }
    </script>
</x-app-layout>
