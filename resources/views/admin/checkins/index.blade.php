<x-app-layout>
    <x-slot name="header">
        <x-app-header role="superadmin" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-superadmin active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        <i class="fas fa-history mr-3"></i>Check-in History
                    </h2>
                    <p class="text-gray-600">{{ $event->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all shadow-md hover:shadow-lg" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Event
                    </a>
                    <a href="{{ route('scanner.index') }}?event_id={{ $event->id }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl" style="color: #1f2937;">
                        <i class="fas fa-qrcode mr-2"></i>
                        QR Scanner
                    </a>
                    <a href="{{ route('admin.checkins.export', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl" style="color: #1f2937;">
                        <i class="fas fa-download mr-2"></i>
                        Export CSV
                    </a>
                </div>
            </div>
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <i class="fas fa-users text-white text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Check-ins</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ number_format($stats['total_checkins']) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-user-check text-white text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Participants</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ number_format($stats['total_participants']) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <i class="fas fa-percentage text-white text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Check-in Rate</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['checkin_rate'] }}%</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <i class="fas fa-clock text-white text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ number_format($stats['total_participants'] - $stats['total_checkins']) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-filter mr-2"></i>
                            Filters
                        </h3>
                        <button onclick="toggleFilters()" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <span id="toggleText">{{ request()->hasAny(['search', 'sport_category', 'department', 'gender', 'date_from', 'date_to']) ? 'Hide' : 'Show' }}</span>
                        </button>
                    </div>

                    <div id="filterSection" style="display: {{ request()->hasAny(['search', 'sport_category', 'department', 'gender', 'date_from', 'date_to']) ? 'block' : 'none' }};">
                        <form method="GET" action="{{ route('admin.checkins.index', $event) }}" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <!-- Search Name -->
                                <div>
                                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Name</label>
                                    <input type="text" 
                                           name="search" 
                                           id="search" 
                                           value="{{ $filters['search'] }}" 
                                           placeholder="Participant name..." 
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                </div>

                                <!-- Sport Category -->
                                <div>
                                    <label for="sport_category" class="block text-sm font-medium text-gray-700 mb-1">Sport Category</label>
                                    <select name="sport_category" 
                                            id="sport_category" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Sports</option>
                                        @foreach($sportCategories as $category)
                                            <option value="{{ $category }}" {{ $filters['sport_category'] === $category ? 'selected' : '' }}>
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Department -->
                                <div>
                                    <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                    <select name="department" 
                                            id="department" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept }}" {{ $filters['department'] === $dept ? 'selected' : '' }}>
                                                {{ $dept }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                    <select name="gender" 
                                            id="gender" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Genders</option>
                                        @foreach($genders as $gender)
                                            <option value="{{ $gender }}" {{ $filters['gender'] === $gender ? 'selected' : '' }}>
                                                {{ $gender }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- From Date -->
                                <div>
                                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                                    <input type="date" 
                                           name="date_from" 
                                           id="date_from" 
                                           value="{{ $filters['date_from'] }}" 
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                </div>

                                <!-- To Date -->
                                <div>
                                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                                    <input type="date" 
                                           name="date_to" 
                                           id="date_to" 
                                           value="{{ $filters['date_to'] }}" 
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark text-text-dark font-semibold rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Apply Filters
                                </button>
                                <a href="{{ route('admin.checkins.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Clear Filters
                                </a>
                                @if(request()->hasAny(['search', 'sport_category', 'department', 'gender', 'date_from', 'date_to']))
                                    <span class="text-sm text-gray-600 ml-2">
                                        ({{ $checkins->total() }} results found)
                                    </span>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
                                <i class="fas fa-times mr-2"></i>
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Check-in History Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-history mr-2"></i>
                        Check-in Records
                    </h3>

                    @if($checkins->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Participant
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Sport Category
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Department
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Check-in Date & Time
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Checked In By
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Details
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($checkins as $checkin)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                                            <span class="text-indigo-600 font-medium text-sm">
                                                                {{ substr($checkin->participant->name, 0, 2) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $checkin->participant->name }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            {{ $checkin->participant->gender ?? 'N/A' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($checkin->participant->sport_category)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        @if($checkin->participant->sport_category === 'Badminton') bg-blue-100 text-blue-800
                                                        @elseif($checkin->participant->sport_category === 'Tenis Meja') bg-green-100 text-green-800
                                                        @elseif($checkin->participant->sport_category === 'Running') bg-purple-100 text-purple-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ $checkin->participant->sport_category }}
                                                    </span>
                                                @else
                                                    <span class="text-sm text-gray-400">N/A</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $checkin->participant->department ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <i class="fas fa-calendar mr-1 text-gray-400"></i>
                                                    {{ $checkin->checked_in_at->format('d M Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <i class="fas fa-clock mr-1 text-gray-400"></i>
                                                    {{ $checkin->checked_in_at->format('H:i:s') }} WIB
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <i class="fas fa-user-shield mr-1 text-gray-400"></i>
                                                    {{ $checkin->checked_in_by ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="showDetails({{ $checkin->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    View Details
                                                </button>
                                                <div id="details-{{ $checkin->id }}" class="hidden">
                                                    <div class="mt-2 p-3 bg-gray-50 rounded text-xs">
                                                        <p><strong>Description:</strong> {{ $checkin->participant->description ?? 'N/A' }}</p>
                                                        <p><strong>Group:</strong> {{ $checkin->participant->group ?? 'N/A' }}</p>
                                                        <p><strong>IP Address:</strong> {{ $checkin->ip_address ?? 'N/A' }}</p>
                                                        <p><strong>Scanner Device:</strong> {{ $checkin->scanner_device ? substr($checkin->scanner_device, 0, 50) . '...' : 'N/A' }}</p>
                                                        @if($checkin->notes)
                                                            <p><strong>Notes:</strong> {{ $checkin->notes }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $checkins->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Check-ins Found</h3>
                            <p class="text-gray-500">
                                @if(array_filter($filters))
                                    No check-ins match your filter criteria. Try adjusting your filters.
                                @else
                                    No participants have checked in yet for this event.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistics by Sport and Department -->
            @if($stats['by_sport'] || $stats['by_department'])
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- By Sport Category -->
                    @if($stats['by_sport'])
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                    <i class="fas fa-chart-pie mr-2"></i>
                                    Check-ins by Sport Category
                                </h3>
                                <div class="space-y-3">
                                    @foreach($stats['by_sport'] as $sport => $count)
                                        <div>
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="font-medium text-gray-700">{{ $sport }}</span>
                                                <span class="text-gray-600">{{ $count }}</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ ($count / $stats['total_checkins']) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- By Department -->
                    @if($stats['by_department'])
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                    <i class="fas fa-building mr-2"></i>
                                    Top 10 Departments
                                </h3>
                                <div class="space-y-3">
                                    @foreach($stats['by_department'] as $dept => $count)
                                        <div>
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="font-medium text-gray-700">{{ $dept }}</span>
                                                <span class="text-gray-600">{{ $count }}</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($count / $stats['total_checkins']) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </main>
    </div>

    <script>
        function showDetails(checkinId) {
            const detailsDiv = document.getElementById('details-' + checkinId);
            if (detailsDiv.classList.contains('hidden')) {
                detailsDiv.classList.remove('hidden');
            } else {
                detailsDiv.classList.add('hidden');
            }
        }

        function toggleFilters() {
            const filterSection = document.getElementById('filterSection');
            const toggleText = document.getElementById('toggleText');
            
            if (filterSection.style.display === 'none') {
                filterSection.style.display = 'block';
                toggleText.textContent = 'Hide';
            } else {
                filterSection.style.display = 'none';
                toggleText.textContent = 'Show';
            }
        }
    </script>
        </main>
    </div>
</x-app-layout>
