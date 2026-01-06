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
                <h2 class="text-4xl font-bold text-orange-500">
                    Event Management
                </h2>
                <a href="{{ route('client.events.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary to-secondary border border-accent rounded-lg font-semibold text-sm text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                    <i class="fas fa-plus mr-2"></i>
                    Create New Event
                </a>
            </div>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if($events->count() > 0)
                <div class="grid gap-6">
                    @foreach($events as $event)
                        <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $event->name }}</h3>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-calendar text-gray-600"></i>
                                            <div>
                                                <p class="text-sm text-gray-600">Date & Time</p>
                                                <p class="font-medium text-gray-800">{{ $event->event_date->format('M d, Y \a\t g:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-map-marker-alt text-gray-600"></i>
                                            <div>
                                                <p class="text-sm text-gray-600">Venue</p>
                                                <p class="font-medium text-gray-800">{{ $event->venue }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user-plus text-gray-600"></i>
                                            <div>
                                                <p class="text-sm text-gray-600">Registration</p>
                                                <div class="flex items-center space-x-2">
                                                    @if($event->allow_registration)
                                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 border border-green-200">
                                                            <i class="fas fa-check mr-1"></i>Open
                                                        </span>
                                                    @else
                                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800 border border-red-200">
                                                            <i class="fas fa-times mr-1"></i>Closed
                                                        </span>
                                                    @endif
                                                    @if(!$event->is_active)
                                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                                            <i class="fas fa-pause mr-1"></i>Inactive
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                        <div class="text-center p-4 bg-white rounded-lg shadow-sm border border-yellow-200">
                                            <i class="fas fa-users text-2xl text-blue-600 mb-2"></i>
                                            <p class="text-2xl font-bold text-blue-600">{{ $event->participants_count }}</p>
                                            <p class="text-sm text-gray-600">Total Participants</p>
                                                </div>
                                        <div class="text-center p-4 bg-white rounded-lg shadow-sm border border-yellow-200">
                                            <i class="fas fa-user-check text-2xl text-green-600 mb-2"></i>
                                            <p class="text-2xl font-bold text-green-600">{{ $event->activated_participants_count }}</p>
                                            <p class="text-sm text-gray-600">Activated</p>
                                        </div>
                                        <div class="text-center p-4 bg-white rounded-lg shadow-sm border border-yellow-200">
                                            <i class="fas fa-clock text-2xl text-yellow-600 mb-2"></i>
                                            <p class="text-2xl font-bold text-yellow-600">{{ $event->participants_count - $event->activated_participants_count }}</p>
                                            <p class="text-sm text-gray-600">Pending</p>
                                        </div>
                                        <div class="text-center p-4 bg-white rounded-lg shadow-sm border border-yellow-200">
                                            <i class="fas fa-check-circle text-2xl text-purple-600 mb-2"></i>
                                            <p class="text-2xl font-bold text-purple-600">{{ $event->checkins()->count() }}</p>
                                            <p class="text-sm text-gray-600">Checked In</p>
                                        </div>
                                    </div>

                                    @if($event->description)
                                        <div class="mb-4 p-4 bg-white rounded-lg border border-yellow-200">
                                            <p class="text-gray-700">{{ Str::limit($event->description, 150) }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-yellow-300">
                                <div class="flex space-x-4">
                                    <a href="{{ route('client.events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-all">
                                        <i class="fas fa-eye mr-2"></i>
                                        View Details
                                    </a>
                                    <a href="{{ route('client.events.participants.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-all">
                                        <i class="fas fa-users mr-2"></i>
                                        Manage Participants
                                    </a>
                                    <a href="{{ route('client.events.edit', $event) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-medium transition-all">
                                        <i class="fas fa-edit mr-2"></i>
                                        Edit
                                    </a>
                                </div>

                                @if($event->allow_registration)
                                    <div class="flex items-center space-x-3 bg-white p-3 rounded-lg border border-yellow-200">
                                        <i class="fas fa-link text-gray-600"></i>
                                        <span class="text-sm text-gray-600 font-medium">Registration URL:</span>
                                        <a href="{{ route('register.show', $event->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium truncate flex-1">
                                            {{ route('register.show', $event->slug) }}
                                        </a>
                                        <button onclick="copyToClipboard('{{ route('register.show', $event->slug) }}')" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded transition-all">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $events->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl border border-yellow-200">
                    <i class="fas fa-calendar-plus text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No events yet</h3>
                    <p class="text-gray-600 mb-6">Get started by creating your first event.</p>
                    <a href="{{ route('client.events.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary to-secondary border border-accent rounded-lg font-semibold text-sm text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus mr-2"></i>
                        Create Your First Event
                    </a>
                </div>
            @endif
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Registration URL copied to clipboard!');
            });
        }
    </script>
</x-app-layout>
