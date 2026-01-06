<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="teams" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        <i class="fas fa-users-cog mr-3"></i>Team Management
                    </h2>
                    <p class="text-gray-600">{{ $event->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Event
                    </a>
                </div>
            </div>

            <!-- Success/Error Messages -->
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

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl p-6 shadow-md border border-blue-200 text-center">
                    <i class="fas fa-users text-2xl text-blue-600 mb-3"></i>
                    <p class="text-3xl font-bold text-blue-600 mb-2">{{ $stats['total_participants'] }}</p>
                    <p class="text-sm text-gray-700 font-medium">Total Participants</p>
                </div>
                <div class="bg-gradient-to-br from-green-100 to-green-50 rounded-xl p-6 shadow-md border border-green-200 text-center">
                    <i class="fas fa-check-circle text-2xl text-green-600 mb-3"></i>
                    <p class="text-3xl font-bold text-green-600 mb-2">{{ $stats['assigned_participants'] }}</p>
                    <p class="text-sm text-gray-700 font-medium">Assigned to Groups</p>
                </div>
                <div class="bg-gradient-to-br from-yellow-100 to-yellow-50 rounded-xl p-6 shadow-md border border-yellow-200 text-center">
                    <i class="fas fa-user-clock text-2xl text-yellow-600 mb-3"></i>
                    <p class="text-3xl font-bold text-yellow-600 mb-2">{{ $stats['unassigned_participants'] }}</p>
                    <p class="text-sm text-gray-700 font-medium">Unassigned</p>
                </div>
                <div class="bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl p-6 shadow-md border border-purple-200 text-center">
                    <i class="fas fa-layer-group text-2xl text-purple-600 mb-3"></i>
                    <p class="text-3xl font-bold text-purple-600 mb-2">{{ $stats['total_groups'] }}</p>
                    <p class="text-sm text-gray-700 font-medium">Total Groups</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-tools mr-2"></i>Team Management Actions
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Auto Distribute Button -->
                    <button onclick="openAutoDistributeModal()" class="inline-flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-random mr-2"></i>
                        Auto Distribute
                    </button>

                    <!-- Manual Assign Button -->
                    <button onclick="openManualAssignModal()" class="inline-flex items-center justify-center px-6 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-hand-pointer mr-2"></i>
                        Manual Assign
                    </button>

                    <!-- Clear All Button -->
                    <button onclick="confirmClearAll()" class="inline-flex items-center justify-center px-6 py-4 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #f3f4f6;">
                        <i class="fas fa-eraser mr-2"></i>
                        Clear All Groups
                    </button>
                </div>
            </div>

            <!-- Groups Display -->
            @if($groups->isNotEmpty())
                <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-layer-group mr-2"></i>Groups Overview
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($groups as $group)
                            @php
                                $groupParticipants = $groupedParticipants[$group] ?? collect();
                            @endphp
                            <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-lg p-4 border-2 border-yellow-300 shadow-sm hover:shadow-md transition-all">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-lg font-bold text-gray-800">{{ $group }}</h4>
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        {{ $groupParticipants->count() }}
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    @foreach($groupParticipants->take(5) as $participant)
                                        <p class="text-sm text-gray-700">
                                            <i class="fas fa-user text-gray-500 mr-2"></i>{{ $participant->name }}
                                        </p>
                                    @endforeach
                                    @if($groupParticipants->count() > 5)
                                        <p class="text-sm text-gray-500 italic">
                                            +{{ $groupParticipants->count() - 5 }} more...
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Participants Table -->
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-list mr-2"></i>All Participants
                </h3>
                
                @if($participants->isEmpty())
                    <p class="text-center text-gray-500 py-8">No participants available for team assignment.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full" id="participantsTable">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-gray-200">
                                    <th class="px-4 py-3 text-left">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Department</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Current Group</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($participants as $participant)
                                    <tr class="border-b hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" name="participant_ids[]" value="{{ $participant->id }}" class="participant-checkbox rounded border-gray-300">
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $participant->name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $participant->department ?? '-' }}</td>
                                        <td class="px-4 py-3">
                                            @if($participant->group)
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                                    {{ $participant->group }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 italic">Unassigned</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($participant->status === 'matched_activated') bg-green-100 text-green-800
                                                @elseif($participant->status === 'present') bg-blue-100 text-blue-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $participant->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- Auto Distribute Modal -->
    <div id="autoDistributeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fas fa-random mr-2 text-blue-600"></i>Auto Distribute Participants
            </h3>
            <form action="{{ route('client.teams.auto-distribute', $event) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Number of Groups</label>
                        <input type="number" name="num_groups" min="2" max="50" value="5" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Group Name Prefix</label>
                        <input type="text" name="group_prefix" value="Group" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Groups will be named: "Group 1", "Group 2", etc.</p>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="include_assigned" id="include_assigned" value="1" class="rounded border-gray-300 mr-2">
                        <label for="include_assigned" class="text-sm text-gray-700">Include already assigned participants</label>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeAutoDistributeModal()" 
                            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg font-semibold transition-all">
                        Distribute
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Manual Assign Modal -->
    <div id="manualAssignModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fas fa-hand-pointer mr-2 text-green-600"></i>Assign to Group
            </h3>
            <form action="{{ route('client.teams.assign', $event) }}" method="POST" id="manualAssignForm">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Group Name</label>
                        <input type="text" name="group_name" required list="existingGroups"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <datalist id="existingGroups">
                            @foreach($groups as $group)
                                <option value="{{ $group }}">
                            @endforeach
                        </datalist>
                        <p class="text-xs text-gray-500 mt-1">Type a new group name or select an existing one</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">
                            <span id="selectedCount">0</span> participant(s) selected
                        </p>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeManualAssignModal()" 
                            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg font-semibold transition-all">
                        Assign
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Select All functionality
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.participant-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelectedCount();
        });

        // Update selected count
        document.querySelectorAll('.participant-checkbox').forEach(cb => {
            cb.addEventListener('change', updateSelectedCount);
        });

        function updateSelectedCount() {
            const count = document.querySelectorAll('.participant-checkbox:checked').length;
            document.getElementById('selectedCount').textContent = count;
        }

        // Auto Distribute Modal
        function openAutoDistributeModal() {
            document.getElementById('autoDistributeModal').classList.remove('hidden');
        }

        function closeAutoDistributeModal() {
            document.getElementById('autoDistributeModal').classList.add('hidden');
        }

        // Manual Assign Modal
        function openManualAssignModal() {
            const selectedCheckboxes = document.querySelectorAll('.participant-checkbox:checked');
            if (selectedCheckboxes.length === 0) {
                alert('Please select at least one participant');
                return;
            }

            // Add selected participant IDs to form
            const form = document.getElementById('manualAssignForm');
            // Remove existing hidden inputs
            form.querySelectorAll('input[name="participant_ids[]"]').forEach(input => input.remove());
            
            // Add new hidden inputs
            selectedCheckboxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'participant_ids[]';
                input.value = cb.value;
                form.appendChild(input);
            });

            updateSelectedCount();
            document.getElementById('manualAssignModal').classList.remove('hidden');
        }

        function closeManualAssignModal() {
            document.getElementById('manualAssignModal').classList.add('hidden');
        }

        // Clear All Confirmation
        function confirmClearAll() {
            if (confirm('Are you sure you want to clear all group assignments? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.teams.clear', $event) }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modals on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAutoDistributeModal();
                closeManualAssignModal();
            }
        });
    </script>
</x-app-layout>

