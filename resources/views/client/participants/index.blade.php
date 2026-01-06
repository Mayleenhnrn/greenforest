<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="events" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">

            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-8">
                <div class="bg-gradient-to-br from-primary to-secondary overflow-hidden shadow-lg rounded-lg border border-accent/30">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-bold text-text-dark">{{ $stats['total'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-text-dark/80 truncate">Total</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-blue-900">{{ $stats['roster'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Roster</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-green-900">{{ $stats['registered'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Registered</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-yellow-900">{{ $stats['pending'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-green-900">{{ $stats['activated'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Activated</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-orange-900">{{ $stats['duplicate'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Duplicate</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-lg font-medium text-red-900">{{ $stats['rejected'] }}</div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Rejected</dt>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Forms for Upload and Manual Add -->
            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <!-- Upload Roster -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 text-text-dark">
                        <h3 class="text-xl font-semibold mb-4">Upload Roster</h3>
                        <form action="{{ route('client.events.participants.upload', $event) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <x-input-label for="roster_file" :value="__('Participant Roster File (.csv)')" />
                                <x-text-input id="roster_file" name="roster_file" type="file" class="mt-1 block w-full file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary/80 file:text-text-dark hover:file:bg-primary" required accept=".csv" />
                                <x-input-error :messages="$errors->get('roster_file')" class="mt-2" />
                            </div>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('client.events.participants.template', $event) }}" class="text-sm text-blue-600 hover:underline">Download Template</a>
                                <button type="submit" class="text-sm bg-primary hover:bg-primary-dark text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                    {{ __('Upload') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Add Manually -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 text-text-dark">
                        <h3 class="text-xl font-semibold mb-4">Add Manually</h3>
                        <form action="{{ route('client.events.participants.store', $event) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($event->registration_fields as $field)
                                    @php
                                        if (is_array($field)) {
                                            $fieldName = $field['name'];
                                            $fieldType = $field['type'];
                                            $fieldOptions = $field['options'] ?? [];
                                        } else {
                                            $fieldName = $field;
                                            $fieldType = 'text';
                                            $fieldOptions = [];
                                        }
                                        // Only name and department are required for manual entry
                                        $isRequired = in_array($fieldName, ['name', 'department']);
                                    @endphp
                                    <div>
                                        <x-input-label :for="$fieldName" :value="ucfirst(str_replace('_', ' ', $fieldName))" />

                                        @if($fieldName === 'department' || $fieldName === 'gender')
                                            {{-- Dropdown for Department and Gender --}}
                                            <select
                                                id="{{ $fieldName }}"
                                                name="{{ $fieldName }}"
                                                class="border-gray-300 focus:border-primary-dark focus:ring-primary-dark rounded-md shadow-sm block mt-1 w-full"
                                                {{ $isRequired ? 'required' : '' }}>
                                                <option value="">Select {{ ucfirst($fieldName) }}</option>
                                                @foreach($fieldOptions as $option)
                                                    <option value="{{ $option }}" {{ old($fieldName) === $option ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            {{-- Regular text input for other fields --}}
                                            <x-text-input
                                                :id="$fieldName"
                                                class="block mt-1 w-full focus:border-primary-dark focus:ring-primary-dark"
                                                :type="$fieldType"
                                                :name="$fieldName"
                                                :value="old($fieldName)"
                                                :required="$isRequired" />
                                        @endif

                                        <x-input-error :messages="$errors->get($fieldName)" class="mt-2" />
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" class="text-sm bg-primary hover:bg-primary-dark text-text-dark font-bold py-2 px-4 rounded-lg shadow-md transition-colors">
                                    {{ __('Add Participant') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Participant List -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-text-dark">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold">Participant List</h3>
                        <button onclick="toggleFilters()" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            Filters
                        </button>
                    </div>

                    <!-- Filter Form -->
                    <div id="filterSection" class="mb-6 bg-gray-50 p-4 rounded-lg" style="display: {{ request()->hasAny(['name', 'department', 'sport_category', 'gender', 'status']) ? 'block' : 'none' }};">
                        <form method="GET" action="{{ route('client.events.participants.index', $event) }}" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                                <!-- Name Filter -->
                                <div>
                                    <label for="filter_name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                                    <input type="text" 
                                           id="filter_name" 
                                           name="name" 
                                           value="{{ request('name') }}"
                                           placeholder="Search name..."
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                </div>

                                <!-- Department Filter -->
                                <div>
                                    <label for="filter_department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                    <select id="filter_department" 
                                            name="department" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                                {{ $dept }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Sport Category Filter -->
                                <div>
                                    <label for="filter_sport_category" class="block text-sm font-medium text-gray-700 mb-1">Sport Category</label>
                                    <select id="filter_sport_category" 
                                            name="sport_category" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Categories</option>
                                        @foreach($sportCategories as $category)
                                            <option value="{{ $category }}" {{ request('sport_category') == $category ? 'selected' : '' }}>
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Gender Filter -->
                                <div>
                                    <label for="filter_gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                    <select id="filter_gender" 
                                            name="gender" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Genders</option>
                                        @foreach($genders as $gender)
                                            <option value="{{ $gender }}" {{ request('gender') == $gender ? 'selected' : '' }}>
                                                {{ $gender }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div>
                                    <label for="filter_status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select id="filter_status" 
                                            name="status" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="matched_activated" {{ request('status') == 'matched_activated' ? 'selected' : '' }}>Matched Activated</option>
                                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                        <option value="duplicate" {{ request('status') == 'duplicate' ? 'selected' : '' }}>Duplicate</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark text-text-dark font-semibold rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Apply Filters
                                </button>
                                <a href="{{ route('client.events.participants.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Clear Filters
                                </a>
                                @if(request()->hasAny(['name', 'department', 'sport_category', 'gender', 'status']))
                                    <span class="text-sm text-gray-600 ml-2">
                                        ({{ $participants->total() }} results found)
                                    </span>
                                @endif
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Sport Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Gender</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-text-light uppercase tracking-wider">Registered At</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-text-light uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($participants as $participant)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-text-dark">
                                            {{ $participant->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            {{ $participant->department ?: '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            @if($participant->sport_category)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $participant->sport_category }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            {{ $participant->gender ?: '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            {{ $participant->description ?: '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'matched_activated' => 'bg-green-100 text-green-800',
                                                    'present' => 'bg-green-100 text-green-800',
                                                    'duplicate' => 'bg-orange-100 text-orange-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                                $colorClass = $statusColors[$participant->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colorClass }}">
                                                {{ ucfirst(str_replace('_', ' ', $participant->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-light">
                                            @if($participant->registered_at)
                                                <div class="text-xs">
                                                    <div class="font-medium">{{ $participant->registered_at->format('M d, Y') }}</div>
                                                    <div class="text-gray-500">{{ $participant->registered_at->format('H:i:s') }}</div>
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-2">
                                                <a href="{{ route('client.events.participants.edit', [$event, $participant]) }}"
                                                   class="text-indigo-600 hover:text-indigo-900 font-medium">
                                                    Edit
                                                </a>
                                                @if($participant->hasActiveTicket())
                                                    <a href="{{ $participant->getTicketUrl() }}"
                                                       target="_blank"
                                                       class="text-green-600 hover:text-green-900 font-medium">
                                                        View Ticket
                                                    </a>
                                                @endif
                                                <button onclick="deleteParticipant({{ $participant->id }})"
                                                        class="text-red-600 hover:text-red-900 font-medium">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-6 py-4 text-center text-sm text-gray-500">No participants found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $participants->links() }}
                    </div>
                </div>
            </div>
            </div>
        </main>
    </div>

    <!-- Delete Forms (hidden) -->
    @foreach($participants as $participant)
        <form id="delete-form-{{ $participant->id }}" action="{{ route('client.events.participants.destroy', [$event, $participant]) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <script>
        function deleteParticipant(participantId) {
            if (confirm('Are you sure you want to delete this participant? This action cannot be undone.')) {
                document.getElementById('delete-form-' + participantId).submit();
            }
        }

        function toggleFilters() {
            const filterSection = document.getElementById('filterSection');
            if (filterSection.style.display === 'none') {
                filterSection.style.display = 'block';
            } else {
                filterSection.style.display = 'none';
            }
        }
    </script>
</x-app-layout>