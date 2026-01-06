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
                        <i class="fas fa-sort-numeric-down mr-3"></i>Manage Seeding
                    </h2>
                    <p class="text-gray-600">{{ $event->name }} - {{ $competition->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.brackets.show', [$event, $competition, $bracket]) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Bracket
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

            <!-- Instructions -->
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-md mb-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle mr-3 mt-1"></i>
                    <div>
                        <p class="font-semibold mb-1">How to use seeding:</p>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            <li>Drag and drop participants to reorder them</li>
                            <li>Higher seeds (1, 2, 3...) are stronger participants</li>
                            <li>The bracket preview shows how participants will be matched</li>
                            <li>Click "Save & Regenerate" to apply the new seeding</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Seeding List -->
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-list-ol mr-2"></i>Participant Seeding
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">Drag to reorder participants by seed position</p>
                    
                    <div id="seedingList" class="space-y-2">
                        @foreach($seeds as $seed)
                            <div class="seeding-item bg-gray-50 border-2 border-gray-300 rounded-lg p-4 cursor-move hover:bg-gray-100 hover:border-blue-400 transition-all"
                                 data-participant-id="{{ $seed->participant_id ?? $seed['participant_id'] }}"
                                 data-participant-type="{{ $seed->participant_type ?? $seed['participant_type'] }}"
                                 data-participant-name="{{ $seed->participant_name ?? $seed['participant_name'] }}">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 mr-4">
                                        <i class="fas fa-grip-vertical text-gray-400 text-xl"></i>
                                    </div>
                                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-500 rounded-full flex items-center justify-center mr-4">
                                        <span class="seed-number text-white font-bold text-lg">{{ $seed->seed_position ?? $seed['seed_position'] }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">{{ $seed->participant_name ?? $seed['participant_name'] }}</p>
                                        <p class="text-xs text-gray-500">Seed Position: <span class="seed-position-text">{{ $seed->seed_position ?? $seed['seed_position'] }}</span></p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bracket Preview -->
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-eye mr-2"></i>Bracket Preview
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">First round matchups based on current seeding</p>
                    
                    <div id="bracketPreview" class="space-y-3">
                        <!-- Preview will be generated by JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('client.brackets.show', [$event, $competition, $bracket]) }}" class="inline-flex items-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>
                <button onclick="saveSeeding()" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                    <i class="fas fa-save mr-2"></i>
                    Save & Regenerate Bracket
                </button>
            </div>
        </main>
    </div>

    <!-- Hidden form for submission -->
    <form id="seedingForm" method="POST" action="{{ route('client.brackets.update-seeding', [$event, $competition, $bracket]) }}">
        @csrf
        <div id="seedsInputContainer"></div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        let sortable;
        
        document.addEventListener('DOMContentLoaded', function() {
            initializeSortable();
            updateBracketPreview();
        });

        function initializeSortable() {
            const seedingList = document.getElementById('seedingList');
            
            sortable = Sortable.create(seedingList, {
                animation: 150,
                handle: '.seeding-item',
                ghostClass: 'bg-blue-100',
                chosenClass: 'bg-blue-50',
                dragClass: 'opacity-50',
                onEnd: function() {
                    updateSeedNumbers();
                    updateBracketPreview();
                }
            });
        }

        function updateSeedNumbers() {
            const items = document.querySelectorAll('.seeding-item');
            items.forEach((item, index) => {
                const seedNumber = index + 1;
                item.querySelector('.seed-number').textContent = seedNumber;
                item.querySelector('.seed-position-text').textContent = seedNumber;
            });
        }

        function updateBracketPreview() {
            const items = document.querySelectorAll('.seeding-item');
            const participants = Array.from(items).map((item, index) => ({
                seed: index + 1,
                name: item.dataset.participantName
            }));

            const preview = document.getElementById('bracketPreview');
            preview.innerHTML = '';

            // Generate first round matchups based on standard tournament seeding
            const matchups = generateMatchups(participants);
            
            matchups.forEach((matchup, index) => {
                const matchDiv = document.createElement('div');
                matchDiv.className = 'bg-gray-50 border-2 border-gray-300 rounded-lg p-4';
                matchDiv.innerHTML = `
                    <div class="text-xs text-gray-500 font-semibold mb-2">Match ${index + 1}</div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between p-2 bg-white rounded border border-gray-200">
                            <span class="font-semibold text-gray-800">${matchup.participant1.name}</span>
                            <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full font-semibold">Seed ${matchup.participant1.seed}</span>
                        </div>
                        <div class="text-center text-gray-400 text-xs font-bold">VS</div>
                        <div class="flex items-center justify-between p-2 bg-white rounded border border-gray-200">
                            <span class="font-semibold text-gray-800">${matchup.participant2.name}</span>
                            <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full font-semibold">Seed ${matchup.participant2.seed}</span>
                        </div>
                    </div>
                `;
                preview.appendChild(matchDiv);
            });
        }

        function generateMatchups(participants) {
            const count = participants.length;
            const bracketSize = Math.pow(2, Math.ceil(Math.log2(count)));
            
            // Generate standard tournament pairings
            const pairings = generatePairings(bracketSize);
            const matchups = [];
            
            pairings.forEach(pairing => {
                const seed1 = pairing[0];
                const seed2 = pairing[1];
                
                const p1 = participants.find(p => p.seed === seed1) || { seed: seed1, name: 'BYE' };
                const p2 = participants.find(p => p.seed === seed2) || { seed: seed2, name: 'BYE' };
                
                // Only show matchups where at least one participant exists
                if (p1.name !== 'BYE' || p2.name !== 'BYE') {
                    matchups.push({
                        participant1: p1,
                        participant2: p2
                    });
                }
            });
            
            return matchups;
        }

        function generatePairings(bracketSize) {
            if (bracketSize === 2) {
                return [[1, 2]];
            }
            
            const halfPairings = generatePairings(bracketSize / 2);
            const pairings = [];
            
            halfPairings.forEach(pairing => {
                pairings.push([pairing[0], bracketSize + 1 - pairing[0]]);
                pairings.push([pairing[1], bracketSize + 1 - pairing[1]]);
            });
            
            return pairings;
        }

        function saveSeeding() {
            if (!confirm('This will regenerate the bracket with the new seeding. All current match results will be lost. Continue?')) {
                return;
            }

            const items = document.querySelectorAll('.seeding-item');
            const seeds = Array.from(items).map((item, index) => ({
                participant_id: parseInt(item.dataset.participantId),
                participant_type: item.dataset.participantType,
                participant_name: item.dataset.participantName,
                seed_position: index + 1
            }));

            // Create hidden inputs for each seed
            const container = document.getElementById('seedsInputContainer');
            container.innerHTML = '';
            
            seeds.forEach((seed, index) => {
                const fields = ['participant_id', 'participant_type', 'participant_name', 'seed_position'];
                fields.forEach(field => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `seeds[${index}][${field}]`;
                    input.value = seed[field];
                    container.appendChild(input);
                });
            });

            document.getElementById('seedingForm').submit();
        }
    </script>
</x-app-layout>
