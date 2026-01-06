<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="competitions" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        <i class="fas fa-trophy mr-3"></i>{{ $competition->name }}
                    </h2>
                    <p class="text-gray-600">{{ $event->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.competitions.index', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back
                    </a>
                    <form action="{{ route('client.competitions.toggle-publish', [$event, $competition]) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 
                            @if($competition->is_published) bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700
                            @else bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700
                            @endif rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                            <i class="fas fa-{{ $competition->is_published ? 'eye-slash' : 'eye' }} mr-2"></i>
                            {{ $competition->is_published ? 'Unpublish' : 'Publish' }}
                        </button>
                    </form>
                    <a href="{{ route('client.competitions.edit', [$event, $competition]) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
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

            <!-- Competition Info -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Scoring Type</p>
                        <p class="text-lg font-bold text-gray-800">{{ ucfirst($competition->scoring_type) }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Competition Level</p>
                        <p class="text-lg font-bold text-gray-800">{{ ucfirst($competition->competition_level) }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Status</p>
                        <p class="text-lg font-bold {{ $competition->is_published ? 'text-green-600' : 'text-gray-600' }}">
                            {{ $competition->is_published ? 'Published' : 'Draft' }}
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Total Scores</p>
                        <p class="text-lg font-bold text-gray-800">{{ $leaderboard->count() }}</p>
                    </div>
                </div>

                @if($competition->is_public)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm text-gray-600">Public Leaderboard URL:</p>
                            @if(!$competition->is_published)
                                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-semibold">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Not Published Yet
                                </span>
                            @else
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Live
                                </span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <input type="text" readonly value="{{ $competition->getPublicUrl() }}" id="leaderboardUrl"
                                   class="flex-1 px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm">
                            <button onclick="copyLeaderboardUrl()" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-semibold transition-all">
                                <i class="fas fa-copy mr-2"></i>Copy
                            </button>
                        </div>
                        @if(!$competition->is_published)
                            <p class="text-xs text-yellow-600 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Click "Publish" button above to make this leaderboard accessible to public
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Tournament Bracket Section -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-sitemap mr-2"></i>Tournament Bracket
                </h3>

                @if(!$bracket)
                    <!-- No bracket exists -->
                    <div class="text-center py-8">
                        <div class="mb-4">
                            <i class="fas fa-sitemap text-6xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-600 mb-4">No tournament bracket has been created for this competition yet.</p>
                        <a href="{{ route('client.brackets.create', [$event, $competition]) }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" 
                           style="color: #1f2937;">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Create Tournament Bracket
                        </a>
                    </div>
                @else
                    <!-- Bracket exists -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Participants</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $bracket->total_participants }}</p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Total Rounds</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $bracket->total_rounds }}</p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Status</p>
                            <p class="text-lg font-bold {{ $bracket->is_published ? 'text-green-600' : 'text-yellow-600' }}">
                                @if($bracket->is_published)
                                    <i class="fas fa-check-circle mr-1"></i>Published
                                @else
                                    <i class="fas fa-edit mr-1"></i>Draft
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($bracket->is_published)
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm text-gray-700 font-semibold">
                                    <i class="fas fa-globe mr-1"></i>Public Bracket URL:
                                </p>
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Live
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" readonly value="{{ $bracket->getPublicUrl() }}" id="bracketUrl"
                                       class="flex-1 px-4 py-2 bg-white border border-green-300 rounded-lg text-sm">
                                <button onclick="copyBracketUrl()" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition-all">
                                    <i class="fas fa-copy mr-2"></i>Copy
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('client.brackets.show', [$event, $competition, $bracket]) }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" 
                           style="color: #1f2937;">
                            <i class="fas fa-eye mr-2"></i>
                            View Bracket
                        </a>
                        
                        <form action="{{ route('client.brackets.toggle-publish', [$event, $competition, $bracket]) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-6 py-3 
                                @if($bracket->is_published) 
                                    bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700
                                @else 
                                    bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700
                                @endif 
                                rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" 
                                style="color: #1f2937;">
                                <i class="fas fa-{{ $bracket->is_published ? 'eye-slash' : 'globe' }} mr-2"></i>
                                {{ $bracket->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>

                        <form action="{{ route('client.brackets.destroy', [$event, $competition, $bracket]) }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this bracket? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                                <i class="fas fa-trash mr-2"></i>
                                Delete Bracket
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Add/Update Score Section -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-plus-circle mr-2"></i><span id="formTitle">Add/Update Score</span>
                </h3>
                <p class="text-sm text-gray-600 mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Select a participant/team to add new score or update existing score
                </p>
                <form id="scoreForm" action="{{ route('client.competitions.scores.add', [$event, $competition]) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @if($competition->competition_level === 'individual')
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Participant *</label>
                                <select id="participantSelect" name="participant_id" required 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                        onchange="loadExistingScore()">
                                    <option value="">Select Participant</option>
                                    @foreach($participants as $participant)
                                        <option value="{{ $participant->id }}" 
                                                data-score="{{ $leaderboard->where('participant_id', $participant->id)->first()->score ?? '' }}"
                                                data-time="{{ $leaderboard->where('participant_id', $participant->id)->first()->time_minutes ?? '' }}"
                                                data-notes="{{ $leaderboard->where('participant_id', $participant->id)->first()->notes ?? '' }}">
                                            {{ $participant->name }} - {{ $participant->department }}
                                            @if($leaderboard->where('participant_id', $participant->id)->count() > 0)
                                                ✓
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Team/Group *</label>
                                <select id="teamSelect" name="team_group" required 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                        onchange="loadExistingScore()">
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group }}"
                                                data-score="{{ $leaderboard->where('team_group', $group)->first()->score ?? '' }}"
                                                data-time="{{ $leaderboard->where('team_group', $group)->first()->time_minutes ?? '' }}"
                                                data-notes="{{ $leaderboard->where('team_group', $group)->first()->notes ?? '' }}">
                                            {{ $group }}
                                            @if($leaderboard->where('team_group', $group)->count() > 0)
                                                ✓
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Score *</label>
                            <input id="scoreInput" type="number" name="score" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                   placeholder="e.g., 20">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Time (minutes)</label>
                            <input id="timeInput" type="number" name="time_minutes" step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                   placeholder="e.g., 20.5 (optional)">
                            <p class="text-xs text-gray-500 mt-1">Used as tiebreaker if scores are equal</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                            <input id="notesInput" type="text" name="notes" placeholder="Optional notes"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-3">
                        <button type="submit" id="submitBtn" class="px-6 py-2 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                            <i class="fas fa-plus mr-2"></i><span id="btnText">Add Score</span>
                        </button>
                        <button type="button" onclick="clearForm()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                            <i class="fas fa-redo mr-2"></i>Clear
                        </button>
                        <span id="updateIndicator" class="hidden text-sm text-blue-600 font-semibold">
                            <i class="fas fa-info-circle mr-1"></i>Updating existing score
                        </span>
                    </div>
                </form>
            </div>

            <!-- Leaderboard -->
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-list-ol mr-2"></i>Leaderboard
                </h3>

                @if($leaderboard->isEmpty())
                    <p class="text-center text-gray-500 py-8">No scores recorded yet. Add scores above to populate the leaderboard.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-yellow-100 to-amber-100 border-b-2 border-yellow-300">
                                    <th class="px-4 py-3 text-left font-bold text-gray-800">Rank</th>
                                    <th class="px-4 py-3 text-left font-bold text-gray-800">
                                        {{ $competition->competition_level === 'individual' ? 'Participant' : 'Team/Group' }}
                                    </th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-800">Score</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-800">Time</th>
                                    <th class="px-4 py-3 text-left font-bold text-gray-800">Notes</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-800">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leaderboard as $index => $score)
                                    <tr class="border-b hover:bg-gray-50 transition-colors
                                        @if($index === 0) bg-yellow-50
                                        @elseif($index === 1) bg-gray-50
                                        @elseif($index === 2) bg-orange-50
                                        @endif">
                                        <td class="px-4 py-3">
                                            @if($index === 0)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-400 text-white rounded-full font-bold">
                                                    <i class="fas fa-trophy"></i>
                                                </span>
                                            @elseif($index === 1)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-400 text-white rounded-full font-bold">
                                                    <i class="fas fa-medal"></i>
                                                </span>
                                            @elseif($index === 2)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-orange-400 text-white rounded-full font-bold">
                                                    <i class="fas fa-award"></i>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-800 rounded-full font-bold">
                                                    {{ $score->rank }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-semibold text-gray-800">
                                            {{ $score->display_name }}
                                            @if($competition->competition_level === 'individual' && $score->participant)
                                                <span class="text-sm text-gray-500 block">{{ $score->participant->department }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center cursor-pointer hover:bg-purple-50 transition-colors" 
                                            onclick="editScore({{ $score->id }}, 'score', {{ $score->score }})"
                                            title="Click to edit score">
                                            <span class="text-lg font-bold text-purple-600">{{ $score->formatted_score }}</span>
                                            <i class="fas fa-pencil-alt text-xs text-gray-400 ml-1 opacity-0 hover:opacity-100"></i>
                                        </td>
                                        <td class="px-4 py-3 text-center cursor-pointer hover:bg-blue-50 transition-colors" 
                                            onclick="editScore({{ $score->id }}, 'time', {{ $score->time_minutes ?? 'null' }})"
                                            title="Click to edit time">
                                            @if($score->formatted_time)
                                                <span class="text-sm font-semibold text-blue-600">
                                                    <i class="fas fa-clock mr-1"></i>{{ $score->formatted_time }}
                                                </span>
                                            @else
                                                <span class="text-sm text-gray-400">-</span>
                                            @endif
                                            <i class="fas fa-pencil-alt text-xs text-gray-400 ml-1 opacity-0 hover:opacity-100"></i>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 cursor-pointer hover:bg-gray-50 transition-colors" 
                                            onclick="editScore({{ $score->id }}, 'notes', '{{ addslashes($score->notes ?? '') }}')"
                                            title="Click to edit notes">
                                            {{ $score->notes ?? '-' }}
                                            <i class="fas fa-pencil-alt text-xs text-gray-400 ml-1 opacity-0 hover:opacity-100"></i>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <form action="{{ route('client.competitions.scores.delete', [$event, $competition, $score]) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this score?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 transition-colors">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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

    <script>
        function loadExistingScore() {
            const select = document.getElementById('{{ $competition->competition_level === 'individual' ? 'participantSelect' : 'teamSelect' }}');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                const score = selectedOption.getAttribute('data-score');
                const time = selectedOption.getAttribute('data-time');
                const notes = selectedOption.getAttribute('data-notes');
                
                if (score) {
                    // Existing score found - populate form for update
                    document.getElementById('scoreInput').value = score;
                    document.getElementById('timeInput').value = time || '';
                    document.getElementById('notesInput').value = notes || '';
                    document.getElementById('btnText').textContent = 'Update Score';
                    document.getElementById('submitBtn').querySelector('i').className = 'fas fa-sync mr-2';
                    document.getElementById('updateIndicator').classList.remove('hidden');
                    document.getElementById('formTitle').textContent = 'Update Score';
                } else {
                    // No existing score - clear form for new entry
                    clearFormInputs();
                }
            } else {
                clearFormInputs();
            }
        }

        function clearFormInputs() {
            document.getElementById('scoreInput').value = '';
            document.getElementById('timeInput').value = '';
            document.getElementById('notesInput').value = '';
            document.getElementById('btnText').textContent = 'Add Score';
            document.getElementById('submitBtn').querySelector('i').className = 'fas fa-plus mr-2';
            document.getElementById('updateIndicator').classList.add('hidden');
            document.getElementById('formTitle').textContent = 'Add/Update Score';
        }

        function clearForm() {
            document.getElementById('scoreForm').reset();
            clearFormInputs();
        }

        function editScore(scoreId, field, currentValue) {
            let promptMessage, inputType;
            
            if (field === 'score') {
                promptMessage = 'Enter new score:';
                inputType = 'number';
            } else if (field === 'time') {
                promptMessage = 'Enter time in minutes (e.g., 20.5):';
                inputType = 'number';
                currentValue = currentValue || '';
            } else {
                promptMessage = 'Enter notes:';
                inputType = 'text';
            }
            
            const newValue = prompt(promptMessage, currentValue);
            
            if (newValue !== null && newValue !== currentValue) {
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.competitions.scores.update', [$event, $competition, ':id']) }}'.replace(':id', scoreId);
                
                // CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                // Method spoofing for PUT
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';
                form.appendChild(methodInput);
                
                // Field value
                const fieldInput = document.createElement('input');
                fieldInput.type = 'hidden';
                fieldInput.name = field === 'time' ? 'time_minutes' : field;
                fieldInput.value = newValue;
                form.appendChild(fieldInput);
                
                // Add to body and submit
                document.body.appendChild(form);
                form.submit();
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function copyLeaderboardUrl() {
            const urlInput = document.getElementById('leaderboardUrl');
            urlInput.select();
            document.execCommand('copy');
            alert('Leaderboard URL copied to clipboard!');
        }

        function copyBracketUrl() {
            const urlInput = document.getElementById('bracketUrl');
            urlInput.select();
            document.execCommand('copy');
            alert('Bracket URL copied to clipboard!');
        }
    </script>
</x-app-layout>

