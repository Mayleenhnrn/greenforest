<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="dashboard" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <h2 class="text-4xl font-bold text-orange-500 mb-8">
                Dashboard
            </h2>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-calendar text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['total_events'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">My Events</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-users text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['total_participants'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Total Participants</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-user-check text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['activated_participants'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Active Participants</p>
                </div>
            </div>

            @if($recent_events->count() > 0)
            <!-- Recent Events -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Recent Events
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($recent_events->take(2) as $event)
                        <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-lg p-5 border border-yellow-200">
                            <div class="flex items-start gap-3 text-gray-800">
                                <div>
                                    <p class="text-lg font-bold mb-1">{{ $event->name }}</p>
                                    <p class="text-sm text-gray-600">{{ Str::limit($event->description, 100) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-lg p-5 border border-yellow-200">
                            <div class="flex items-center gap-3 text-gray-800">
                                <i class="fas fa-calendar text-gray-600"></i>
                                <p class="text-base font-medium">{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('d F Y') : 'Date TBD' }}</p>
                            </div>
                        </div>

                        <div class="md:col-span-2 bg-gradient-to-br from-yellow-100 to-amber-50 rounded-lg p-5 border border-yellow-200">
                            <div class="flex items-center gap-3 text-gray-800">
                                <i class="fas fa-map-marker-alt text-gray-600"></i>
                                <p class="text-base font-medium">{{ $event->location ?: 'Location TBD' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Quick Actions
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-lg p-6 border border-yellow-200">
                        <h4 class="text-xl font-bold text-gray-800 mb-4">
                            Event Management
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Create and manage your events</p>
                        <a href="{{ route('client.events.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-md font-semibold text-xs text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                            Create New Event
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-lg p-6 border border-yellow-200">
                        <h4 class="text-xl font-bold text-gray-800 mb-4">
                            View All Events
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Manage participants and settings</p>
                        <a href="{{ route('client.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-md font-semibold text-xs text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                            View Events
                        </a>
                    </div>
                </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</x-app-layout>
