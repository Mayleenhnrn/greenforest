<x-app-layout>
    <x-slot name="header">
        <x-app-header role="superadmin" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-superadmin active="dashboard" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <h2 class="text-4xl font-bold text-orange-500 mb-8">
                Super Admin Dashboard
            </h2>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-users text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['total_clients'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Total Clients</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-calendar text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['total_events'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Total Events</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-user-check text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['total_participants'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Total Participants</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-all border border-yellow-200">
                    <div class="flex items-center justify-between mb-3">
                        <i class="fas fa-calendar-check text-3xl text-gray-600"></i>
                    </div>
                    <h3 class="text-5xl font-bold text-gray-800 mb-2">{{ $stats['active_events'] }}</h3>
                    <p class="text-gray-700 text-base font-medium">Active Events</p>
                </div>
            </div>

            <!-- Recent Events -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-yellow-100 to-amber-50 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800">Recent Events</h3>
                </div>
                <div class="p-6">
                    @if($recent_events->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recent_events as $event)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $event->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $event->client->company_name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $event->event_date->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($event->is_active)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('admin.events.show', $event) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No events found.</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-lg p-6 border border-yellow-200">
                        <h4 class="text-xl font-bold text-gray-800 mb-4">
                            Client Management
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Manage clients and their access</p>
                        <a href="{{ route('admin.clients.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-md font-semibold text-xs text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                            Manage Clients
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-lg p-6 border border-yellow-200">
                        <h4 class="text-xl font-bold text-gray-800 mb-4">
                            Event Management
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">View and manage all events</p>
                        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-md font-semibold text-xs text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-lg">
                            View All Events
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

</x-app-layout>

