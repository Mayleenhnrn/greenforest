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
                        <i class="fas fa-plus-circle mr-3"></i>Create Tournament Bracket
                    </h2>
                    <p class="text-gray-600">{{ $event->name }} - {{ $competition->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.competitions.show', [$event, $competition]) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back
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

            <!-- Competition Info Card -->
            <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-xl p-6 mb-8 shadow-xl">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-trophy text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Competition</p>
                            <p class="text-lg font-bold" style="color: #111827;">{{ $competition->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-users text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Total Participants</p>
                            <p class="text-3xl font-bold" style="color: #111827;">{{ $participantCount }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-full p-4 shadow-md">
                            <i class="fas fa-layer-group text-3xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #1f2937;">Competition Level</p>
                            <p class="text-lg font-bold" style="color: #111827;">{{ ucfirst($competition->competition_level) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bracket Creation Form -->
            <div class="bg-white rounded-xl shadow-md p-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-sitemap mr-2"></i>Bracket Configuration
                </h3>

                @if($participantCount < 2)
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-md mb-6" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <div>
                                <p class="font-semibold">Insufficient Participants</p>
                                <p class="text-sm">You need at least 2 participants to create a tournament bracket. Please add more participants to the competition first.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Bracket Info -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-md mb-6">
                        <h4 class="font-bold text-blue-800 mb-3">
                            <i class="fas fa-info-circle mr-2"></i>Bracket Information
                        </h4>
                        <div class="space-y-2 text-sm text-blue-700">
                            <p><i class="fas fa-check mr-2"></i>A single-elimination tournament bracket will be created</p>
                            <p><i class="fas fa-check mr-2"></i>Total rounds needed: <strong>{{ (int) ceil(log($participantCount, 2)) }}</strong></p>
                            @if($participantCount !== pow(2, ceil(log($participantCount, 2))))
                                @php
                                    $nextPowerOfTwo = pow(2, ceil(log($participantCount, 2)));
                                    $byesNeeded = $nextPowerOfTwo - $participantCount;
                                @endphp
                                <p><i class="fas fa-check mr-2"></i>Byes will be assigned: <strong>{{ $byesNeeded }}</strong> (to balance the bracket)</p>
                                <p class="text-xs italic">Top-seeded participants will receive byes and advance automatically to the next round</p>
                            @else
                                <p><i class="fas fa-check mr-2"></i>Perfect bracket size - no byes needed</p>
                            @endif
                            <p><i class="fas fa-check mr-2"></i>Standard tournament seeding will be applied by default</p>
                        </div>
                    </div>

                    <!-- Seeding Options -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-3">
                            <i class="fas fa-sort-numeric-down mr-2"></i>Seeding Options
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">
                            Choose how you want to seed the participants in the bracket:
                        </p>
                        
                        <div class="space-y-3">
                            <label class="flex items-start p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                <input type="radio" name="seeding_option" value="default" checked class="mt-1 mr-3 w-5 h-5 text-blue-600">
                                <div>
                                    <span class="font-semibold text-gray-800">Use Default Seeding</span>
                                    <p class="text-sm text-gray-600 mt-1">Participants will be seeded based on their order in the competition. Standard tournament seeding pattern will be applied (1 vs lowest, 2 vs second-lowest, etc.)</p>
                                </div>
                            </label>
                            
                            <label class="flex items-start p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                <input type="radio" name="seeding_option" value="manual" class="mt-1 mr-3 w-5 h-5 text-blue-600">
                                <div>
                                    <span class="font-semibold text-gray-800">Manual Seeding</span>
                                    <p class="text-sm text-gray-600 mt-1">You will be taken to the seeding interface where you can manually arrange participants using drag-and-drop before the bracket is generated.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Create Bracket Form -->
                    <form action="{{ route('client.brackets.store', [$event, $competition]) }}" method="POST" id="createBracketForm">
                        @csrf
                        <input type="hidden" name="use_manual_seeding" id="useManualSeeding" value="0">
                        
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 px-6 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 rounded-lg font-bold text-lg transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                                <i class="fas fa-plus-circle mr-2"></i>Create Bracket
                            </button>
                            <a href="{{ route('client.competitions.show', [$event, $competition]) }}" class="px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-bold text-lg transition-all text-center">
                                Cancel
                            </a>
                        </div>
                    </form>

                    <!-- Additional Info -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <h5 class="font-semibold text-gray-800 mb-2">
                            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>What happens next?
                        </h5>
                        <ul class="text-sm text-gray-600 space-y-1 ml-6">
                            <li>• The bracket structure will be generated with all matches</li>
                            <li>• You can view and manage the bracket from the competition page</li>
                            <li>• Record match results as the tournament progresses</li>
                            <li>• Winners will automatically advance to the next round</li>
                            <li>• You can publish the bracket for public viewing when ready</li>
                        </ul>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        // Update hidden input based on seeding option selection
        document.querySelectorAll('input[name="seeding_option"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('useManualSeeding').value = this.value === 'manual' ? '1' : '0';
            });
        });
    </script>
</x-app-layout>
