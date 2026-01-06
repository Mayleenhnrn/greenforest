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
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        {{ $event->name }}
                    </h2>
                    <p class="text-gray-600">Event Details & Analytics</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all shadow-md hover:shadow-lg" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Events
                    </a>
                    <a href="{{ route('client.teams.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-gray-800 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl border-2 border-amber-600">
                        <i class="fas fa-users-cog mr-2"></i>
                        Manage Teams
                    </a>
                    <a href="{{ route('client.competitions.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-gray-800 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl border-2 border-yellow-600">
                        <i class="fas fa-trophy mr-2"></i>
                        Competitions
                    </a>
                    <a href="{{ route('client.events.edit', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border-2 border-accent rounded-lg font-semibold text-sm text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark transition-all duration-150 shadow-md hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Event
                    </a>
                </div>
            </div>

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
                            <i class="fas fa-chart-line text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Attendance Rate</p>
                            <p class="text-3xl font-bold" style="color: #111827;">
                                {{ $stats['total_participants'] > 0 ? round(($stats['checked_in_participants'] / $stats['total_participants']) * 100, 1) : 0 }}%
                            </p>
                            <p class="text-sm" style="color: #1f2937;">{{ $stats['checked_in_participants'] }} / {{ $stats['total_participants'] }} checked in</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-blue-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-users text-3xl text-blue-500"></i>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-semibold">Total</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['total_participants'] }}</p>
                    <p class="text-sm text-gray-600">Participants</p>
                </div>
                
                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-gray-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-list text-3xl text-gray-500"></i>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full font-semibold">Roster</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['roster_participants'] }}</p>
                    <p class="text-sm text-gray-600">From Roster</p>
                </div>
                
                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-clock text-3xl text-yellow-500"></i>
                        <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full font-semibold">Waiting</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['pending_participants'] }}</p>
                    <p class="text-sm text-gray-600">Pending</p>
                </div>
                
                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-green-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-user-check text-3xl text-green-500"></i>
                        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full font-semibold">Active</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['activated_participants'] }}</p>
                    <p class="text-sm text-gray-600">Activated</p>
                </div>
                
                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-purple-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-check-circle text-3xl text-purple-500"></i>
                        <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full font-semibold">Present</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['checked_in_participants'] }}</p>
                    <p class="text-sm text-gray-600">Checked In</p>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-lg hover:shadow-xl transition-all border-l-4 border-red-500">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-user-times text-3xl text-red-500"></i>
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-semibold">Absent</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['activated_participants'] - $stats['checked_in_participants'] }}</p>
                    <p class="text-sm text-gray-600">Not Checked In</p>
                </div>
            </div>

            <!-- Sport Category Statistics -->
            <div class="bg-white rounded-2xl p-6 shadow-xl mb-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-full p-3 mr-3 shadow-md">
                        <i class="fas fa-running text-xl" style="color: #1f2937;"></i>
                    </div>
                    Sport Category Breakdown
                </h3>
                
                @php
                    $sportStats = $event->participants()
                        ->selectRaw('sport_category, 
                            COUNT(*) as total,
                            SUM(CASE WHEN status = "matched_activated" THEN 1 ELSE 0 END) as activated,
                            SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
                        ->whereNotNull('sport_category')
                        ->groupBy('sport_category')
                        ->get();
                @endphp

                @if($sportStats->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-info-circle text-gray-400 text-5xl mb-4"></i>
                        <p class="text-gray-500">No sport category data available yet</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($sportStats as $sport)
                            @php
                                $checkedIn = $sport->present;
                                $total = $sport->total;
                                $percentage = $total > 0 ? round(($checkedIn / $total) * 100, 1) : 0;
                                
                                $colors = [
                                    'Badminton' => ['bg' => 'bg-blue-500', 'text' => 'text-blue-600', 'light' => 'bg-blue-50', 'border' => 'border-blue-500'],
                                    'Tenis Meja' => ['bg' => 'bg-green-500', 'text' => 'text-green-600', 'light' => 'bg-green-50', 'border' => 'border-green-500'],
                                    'Running' => ['bg' => 'bg-purple-500', 'text' => 'text-purple-600', 'light' => 'bg-purple-50', 'border' => 'border-purple-500'],
                                ];
                                $color = $colors[$sport->sport_category] ?? ['bg' => 'bg-gray-500', 'text' => 'text-gray-600', 'light' => 'bg-gray-50', 'border' => 'border-gray-500'];
                            @endphp
                            
                            <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl p-6 border-2 {{ $color['border'] }} shadow-lg hover:shadow-xl transition-all">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-bold {{ $color['text'] }}">{{ $sport->sport_category }}</h4>
                                    <div class="{{ $color['bg'] }} rounded-full p-3 shadow-md">
                                        <i class="fas fa-{{ $sport->sport_category === 'Badminton' ? 'shuttlecock' : ($sport->sport_category === 'Tenis Meja' ? 'table-tennis' : 'running') }} text-xl" style="color: #1f2937;"></i>
                                    </div>
                                </div>
                                
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Total Participants</span>
                                        <span class="text-2xl font-bold text-gray-800">{{ $sport->total }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Activated</span>
                                        <span class="text-lg font-semibold text-green-600">{{ $sport->activated }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Checked In</span>
                                        <span class="text-lg font-semibold text-purple-600">{{ $sport->present }}</span>
                                    </div>
                                    
                                    <div class="pt-3 border-t border-gray-200">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-sm font-medium text-gray-700">Attendance Rate</span>
                                            <span class="text-lg font-bold {{ $color['text'] }}">{{ $percentage }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-3">
                                            <div class="{{ $color['bg'] }} h-3 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl mb-8 border border-gray-200">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center">
                        <div class="bg-gradient-to-r from-yellow-400 to-amber-500 rounded-full p-4 mr-4 shadow-md">
                            <i class="fas fa-building text-gray-800 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-gray-800">Department Breakdown</h3>
                            <p class="text-gray-600 mt-1">Participant distribution and attendance by department</p>
                        </div>
                    </div>
                </div>

                <div class="grid md:grid-cols-1 gap-6">
                    <!-- Department Chart -->
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-8 border border-gray-200 shadow-lg">
                        <div class="relative bg-white rounded-xl p-8" style="height: 600px;">
                            <canvas id="departmentChart"></canvas>
                        </div>
                        @if($departmentStats->isEmpty())
                            <p class="text-center text-gray-500 text-sm mt-4">No department data available</p>
                        @else
                            <!-- Department Summary Table -->
                            <div class="mt-6 overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-3 py-2 text-left font-medium text-gray-700">Department</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-700">Total</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-700">Activated</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-700">Checked In</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-700">Pending</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($departmentStats as $dept)
                                            <tr class="border-t">
                                                <td class="px-3 py-2 font-medium">{{ $dept->department }}</td>
                                                <td class="px-3 py-2 text-center">{{ $dept->total }}</td>
                                                <td class="px-3 py-2 text-center text-green-600">{{ $dept->activated }}</td>
                                                <td class="px-3 py-2 text-center text-purple-600">{{ $dept->checked_in }}</td>
                                                <td class="px-3 py-2 text-center text-yellow-600">{{ $dept->pending }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Left Column - Event Details -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Description Card -->
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-align-left text-gray-600 mr-3"></i>
                            Description
                        </h3>
                        <div class="bg-white p-4 rounded-lg border border-yellow-200">
                            <p class="text-gray-700 leading-relaxed">{{ $event->description ?? 'No description provided.' }}</p>
                        </div>
                    </div>

                    <!-- Instructions Card -->
                    <div class="bg-gradient-to-br from-yellow-100 to-amber-50 rounded-xl p-6 shadow-md border border-yellow-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-clipboard-list text-gray-600 mr-3"></i>
                            Instructions for Participants
                        </h3>
                        <div class="bg-white p-4 rounded-lg border border-yellow-200">
                            <p class="text-gray-700 leading-relaxed">{{ $event->instructions ?? 'No instructions provided.' }}</p>
                        </div>
                    </div>

                    <!-- Quick Actions Card -->
                    <div class="bg-white rounded-xl p-6 shadow-xl border border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-full p-2 mr-3 shadow-md">
                                <i class="fas fa-bolt" style="color: #1f2937;"></i>
                            </div>
                            Quick Actions
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('client.events.participants.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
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
                            
                            <a href="{{ route('client.checkins.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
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
                            
                            <a href="{{ route('client.teams.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-users-cog text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">Teams</p>
                                        <p class="text-sm" style="color: #374151;">Manage groups</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('client.competitions.index', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-gray-900 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-black/5 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-black/10 rounded-lg p-3 mr-3">
                                        <i class="fas fa-trophy text-2xl text-gray-900"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg text-gray-900">Competitions</p>
                                        <p class="text-sm text-gray-800">Manage scores</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('client.events.edit', $event) }}" class="group relative overflow-hidden bg-gradient-to-br from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 rounded-xl p-4 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="relative flex items-center">
                                    <div class="bg-white/30 rounded-lg p-3 mr-3">
                                        <i class="fas fa-edit text-2xl" style="color: #1f2937;"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg" style="color: #1f2937;">Edit Event</p>
                                        <p class="text-sm" style="color: #374151;">Update details</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Event Info -->
                <div class="space-y-6">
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
                                               value="{{ url('/register/' . $event->slug) }}"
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
                                        Share this URL with participants to allow them to register for the event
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

                            @if($event->allow_registration)
                                <!-- Registration URL -->
                                <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                    <div class="flex items-center mb-3">
                                        <i class="fas fa-link text-gray-600 mr-2"></i>
                                        <h4 class="font-semibold text-gray-800">Registration URL</h4>
                                    </div>
                                    <div class="flex items-center space-x-2 ml-6">
                                        <input type="text" id="reg-url" readonly value="{{ route('register.show', $event->slug) }}" class="flex-1 bg-gray-100 border border-gray-300 rounded-lg text-sm p-2 text-gray-700">
                                        <button onclick="copyToClipboard('{{ route('register.show', $event->slug) }}')" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-200 rounded-lg transition-all">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Registration URL copied to clipboard!');
            }, function(err) {
                alert('Could not copy text: ', err);
            });
        }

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

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Department Chart
            @if($departmentStats->isNotEmpty())
                const departmentCtx = document.getElementById('departmentChart').getContext('2d');

                const departmentData = {
                    labels: [
                        @foreach($departmentStats as $dept)
                            '{{ $dept->department }}',
                        @endforeach
                    ],
                    datasets: [{
                        label: 'Total Participants',
                        data: [
                            @foreach($departmentStats as $dept)
                                {{ $dept->total }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(59, 130, 246, 0.85)', // Blue - Enhanced
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(59, 130, 246, 0.95)',
                        hoverBorderWidth: 3
                    }, {
                        label: 'Activated',
                        data: [
                            @foreach($departmentStats as $dept)
                                {{ $dept->activated }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(16, 185, 129, 0.85)', // Green - Enhanced
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(16, 185, 129, 0.95)',
                        hoverBorderWidth: 3
                    }, {
                        label: 'Checked In',
                        data: [
                            @foreach($departmentStats as $dept)
                                {{ $dept->checked_in }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(139, 92, 246, 0.85)', // Purple - Enhanced
                        borderColor: 'rgba(139, 92, 246, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(139, 92, 246, 0.95)',
                        hoverBorderWidth: 3
                    }, {
                        label: 'Pending',
                        data: [
                            @foreach($departmentStats as $dept)
                                {{ $dept->pending }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(245, 158, 11, 0.85)', // Yellow/amber - Enhanced
                        borderColor: 'rgba(245, 158, 11, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(245, 158, 11, 0.95)',
                        hoverBorderWidth: 3
                    }]
                };

                const departmentConfig = {
                    type: 'bar',
                    data: departmentData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: 'Participant Status by Department',
                                font: {
                                    size: 18,
                                    weight: 'bold'
                                },
                                padding: {
                                    bottom: 25
                                }
                            },
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                borderColor: 'rgba(245, 158, 11, 1)',
                                borderWidth: 1,
                                titleFont: {
                                    size: 14
                                },
                                bodyFont: {
                                    size: 13
                                },
                                padding: 12,
                                callbacks: {
                                    title: function(context) {
                                        return 'Department: ' + context[0].label;
                                    },
                                    label: function(context) {
                                        const total = departmentData.datasets[0].data[context.dataIndex];
                                        const percentage = total > 0 ? Math.round((context.parsed.y / total) * 100) : 0;
                                        return context.dataset.label + ': ' + context.parsed.y + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    font: {
                                        size: 13,
                                        weight: '500'
                                    },
                                    color: '#374151'
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.08)',
                                    lineWidth: 1,
                                    drawBorder: false
                                },
                                title: {
                                    display: true,
                                    text: 'Number of Participants',
                                    font: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    color: '#1F2937',
                                    padding: {top: 10, bottom: 10}
                                }
                            },
                            x: {
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 0,
                                    font: {
                                        size: 13,
                                        weight: '500'
                                    },
                                    color: '#374151'
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                },
                                title: {
                                    display: true,
                                    text: 'Department',
                                    font: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    color: '#1F2937',
                                    padding: {top: 10, bottom: 10}
                                }
                            }
                        }
                    }
                };

                new Chart(departmentCtx, departmentConfig);
            @endif
        });
    </script>
</x-app-layout>
