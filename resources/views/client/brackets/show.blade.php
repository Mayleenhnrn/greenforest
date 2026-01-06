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
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-4xl font-bold text-orange-500">
                            <i class="fas fa-sitemap mr-3"></i>Tournament Bracket
                        </h2>
                        @if($isComplete)
                            <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full font-bold text-sm shadow-lg">
                                <i class="fas fa-check-circle mr-2"></i>COMPLETE
                            </span>
                        @endif
                    </div>
                    <p class="text-gray-600">{{ $event->name }} - {{ $competition->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.competitions.show', [$event, $competition]) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back
                    </a>
                    <form action="{{ route('client.brackets.toggle-publish', [$event, $competition, $bracket]) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 
                            @if($bracket->is_published) bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700
                            @else bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700
                            @endif rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                            <i class="fas fa-{{ $bracket->is_published ? 'eye-slash' : 'eye' }} mr-2"></i>
                            {{ $bracket->is_published ? 'Unpublish' : 'Publish' }}
                        </button>
                    </form>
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

            @if(session('info'))
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-md mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle mr-3"></i>
                        <p>{{ session('info') }}</p>
                    </div>
                </div>
            @endif

            <!-- Bracket Info -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Total Participants</p>
                        <p class="text-lg font-bold text-gray-800">{{ $bracket->total_participants }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Total Rounds</p>
                        <p class="text-lg font-bold text-gray-800">{{ $bracket->total_rounds }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Status</p>
                        <p class="text-lg font-bold {{ $bracket->is_published ? 'text-green-600' : 'text-gray-600' }}">
                            {{ $bracket->is_published ? 'Published' : 'Draft' }}
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Completion</p>
                        <p class="text-lg font-bold {{ $isComplete ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $isComplete ? 'Complete' : 'In Progress' }}
                        </p>
                    </div>
                </div>

                @if($bracket->is_published)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm text-gray-600">Public Bracket URL:</p>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>Live
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <input type="text" readonly value="{{ $bracket->getPublicUrl() }}" id="bracketUrl"
                                   class="flex-1 px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm">
                            <button onclick="copyBracketUrl()" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-semibold transition-all">
                                <i class="fas fa-copy mr-2"></i>Copy
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Winner Display -->
            @if($isComplete && $winner)
                <div class="bg-gradient-to-r from-yellow-400 to-amber-500 rounded-xl p-6 mb-8 shadow-xl border-4 border-yellow-600">
                    <div class="text-center">
                        <i class="fas fa-trophy text-6xl text-gray-800 mb-4"></i>
                        <h3 class="text-3xl font-bold text-gray-800 mb-2">Tournament Winner</h3>
                        <p class="text-4xl font-extrabold text-gray-900">{{ $winner['name'] }}</p>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3 mb-8">
                <a href="{{ route('client.brackets.seeding', [$event, $competition, $bracket]) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                    <i class="fas fa-sort-numeric-down mr-2"></i>
                    Manage Seeding
                </a>
                <button onclick="confirmRegenerate()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Regenerate Bracket
                </button>
                <button onclick="confirmReset()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                    <i class="fas fa-redo mr-2"></i>
                    Reset Bracket
                </button>
                <div class="relative inline-block">
                    <button onclick="toggleExportMenu()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-download mr-2"></i>
                        Export
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div id="exportMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-10">
                        <a href="{{ route('client.brackets.export-pdf', [$event, $competition, $bracket]) }}" class="block px-4 py-3 hover:bg-gray-100 text-gray-800 font-medium rounded-t-lg transition-colors">
                            <i class="fas fa-file-pdf mr-2 text-red-500"></i>
                            Export as PDF
                        </a>
                        <button onclick="exportAsPng()" class="w-full text-left px-4 py-3 hover:bg-gray-100 text-gray-800 font-medium rounded-b-lg transition-colors">
                            <i class="fas fa-image mr-2 text-blue-500"></i>
                            Export as PNG
                        </button>
                    </div>
                </div>
                <form action="{{ route('client.brackets.destroy', [$event, $competition, $bracket]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this bracket? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Bracket
                    </button>
                </form>
            </div>

            <!-- Bracket Tree -->
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-project-diagram mr-2"></i>Bracket Structure
                </h3>
                
                <x-bracket-tree :bracketStructure="$bracketStructure" :bracket="$bracket" />
            </div>
        </main>
    </div>

    <!-- Match Result Modal -->
    <div id="matchResultModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
            <div class="bg-gradient-to-r from-orange-500 to-amber-500 p-6 rounded-t-xl">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-trophy mr-2"></i>Record Match Result
                </h3>
            </div>
            
            <form id="matchResultForm" method="POST" class="p-6">
                @csrf
                <input type="hidden" id="matchId" name="match_id">
                
                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-4">Select the winner of this match:</p>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                            <input type="radio" name="winner" id="participant1Radio" value="1" class="mr-3 w-5 h-5 text-blue-600">
                            <div class="flex-1">
                                <span id="participant1Name" class="font-semibold text-gray-800"></span>
                                <span id="participant1Seed" class="text-sm text-gray-500 ml-2"></span>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                            <input type="radio" name="winner" id="participant2Radio" value="2" class="mr-3 w-5 h-5 text-blue-600">
                            <div class="flex-1">
                                <span id="participant2Name" class="font-semibold text-gray-800"></span>
                                <span id="participant2Seed" class="text-sm text-gray-500 ml-2"></span>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Scores (Optional)</label>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="score1" id="score1" placeholder="Score 1" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <input type="text" name="score2" id="score2" placeholder="Score 2" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-check mr-2"></i>Save Result
                    </button>
                    <button type="button" onclick="closeMatchModal()" class="px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl p-8 text-center">
            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-purple-600 mx-auto mb-4"></div>
            <p class="text-lg font-semibold text-gray-800">Exporting bracket...</p>
            <p class="text-sm text-gray-600 mt-2">Please wait</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function copyBracketUrl() {
            const urlInput = document.getElementById('bracketUrl');
            urlInput.select();
            document.execCommand('copy');
            alert('Bracket URL copied to clipboard!');
        }

        function confirmRegenerate() {
            if (confirm('Are you sure you want to regenerate this bracket? All existing matches and results will be deleted and the bracket will be recreated with the current seeding.')) {
                // Submit regenerate form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.brackets.regenerate', [$event, $competition, $bracket]) }}';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        function confirmReset() {
            if (confirm('Are you sure you want to reset this bracket? All match results will be cleared, but the bracket structure will be preserved.')) {
                // Submit reset form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.brackets.reset', [$event, $competition, $bracket]) }}';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        function toggleExportMenu() {
            const menu = document.getElementById('exportMenu');
            menu.classList.toggle('hidden');
        }

        // Close export menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('exportMenu');
            const exportButton = event.target.closest('button');
            
            if (!exportButton || !exportButton.onclick || exportButton.onclick.toString().indexOf('toggleExportMenu') === -1) {
                if (!menu.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            }
        });

        function showLoading() {
            document.getElementById('loadingIndicator').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loadingIndicator').classList.add('hidden');
        }

        async function exportAsPng() {
            showLoading();
            document.getElementById('exportMenu').classList.add('hidden');

            try {
                // Fetch the HTML for export
                const response = await fetch('{{ route('client.brackets.export-png', [$event, $competition, $bracket]) }}');
                const data = await response.json();

                if (!data.success) {
                    throw new Error(data.message || 'Export failed');
                }

                // Create a temporary container
                const container = document.createElement('div');
                container.innerHTML = data.html;
                container.style.position = 'absolute';
                container.style.left = '-9999px';
                container.style.top = '0';
                container.style.width = '1200px';
                document.body.appendChild(container);

                // Wait for images to load
                await new Promise(resolve => setTimeout(resolve, 500));

                // Convert to canvas
                const canvas = await html2canvas(container, {
                    backgroundColor: '#ffffff',
                    scale: 2,
                    logging: false,
                    useCORS: true
                });

                // Remove temporary container
                document.body.removeChild(container);

                // Convert canvas to blob and download
                canvas.toBlob(function(blob) {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'bracket-{{ \Str::slug($event->name) }}-{{ \Str::slug($competition->name) }}-' + new Date().toISOString().split('T')[0] + '.png';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    URL.revokeObjectURL(url);
                    
                    hideLoading();
                });

            } catch (error) {
                console.error('Export error:', error);
                alert('Failed to export bracket as PNG. Please try again.');
                hideLoading();
            }
        }

        function openMatchModal(matchId, participant1Name, participant1Seed, participant2Name, participant2Seed) {
            document.getElementById('matchId').value = matchId;
            document.getElementById('participant1Name').textContent = participant1Name;
            document.getElementById('participant1Seed').textContent = participant1Seed ? `(Seed ${participant1Seed})` : '';
            document.getElementById('participant2Name').textContent = participant2Name;
            document.getElementById('participant2Seed').textContent = participant2Seed ? `(Seed ${participant2Seed})` : '';
            
            // Set form action
            document.getElementById('matchResultForm').action = 
                '{{ route('client.matches.update-result', [$event, $competition, $bracket, ':matchId']) }}'.replace(':matchId', matchId);
            
            // Show modal
            document.getElementById('matchResultModal').classList.remove('hidden');
        }

        function closeMatchModal() {
            document.getElementById('matchResultModal').classList.add('hidden');
            document.getElementById('matchResultForm').reset();
        }

        // Close modal on outside click
        document.getElementById('matchResultModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMatchModal();
            }
        });
    </script>
</x-app-layout>
