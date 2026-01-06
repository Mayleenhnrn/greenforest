<x-app-layout>
    <x-slot name="header">
        <x-app-header role="client" />
    </x-slot>

    <div class="flex">
        <!-- Sidebar -->
        <x-sidebar-client active="competitions" />

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-orange-500 mb-2">
                        <i class="fas fa-edit mr-3"></i>Edit Competition
                    </h2>
                    <p class="text-gray-600">{{ $event->name }}</p>
                </div>
                <a href="{{ route('client.competitions.show', [$event, $competition]) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Competition
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-md p-8 border border-gray-200">
                <form action="{{ route('client.competitions.update', [$event, $competition]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Competition Name *</label>
                            <input type="text" name="name" value="{{ old('name', $competition->name) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">{{ old('description', $competition->description) }}</textarea>
                        </div>

                        <!-- Scoring Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Scoring Type *</label>
                            <select name="scoring_type" id="scoring_type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                @foreach(\App\Models\Competition::getScoringTypes() as $value => $label)
                                    <option value="{{ $value }}" {{ old('scoring_type', $competition->scoring_type) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Competition Level -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Competition Level *</label>
                            <select name="competition_level" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                @foreach(\App\Models\Competition::getCompetitionLevels() as $value => $label)
                                    <option value="{{ $value }}" {{ old('competition_level', $competition->competition_level) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Max Score (for points-based) -->
                        <div id="max_score_field">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Maximum Score</label>
                            <input type="number" name="max_score" value="{{ old('max_score', $competition->max_score ?? 100) }}" min="1"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <p class="text-xs text-gray-500 mt-1">Optional: Set a maximum score for this competition</p>
                        </div>

                        <!-- Time Unit (for time-based) -->
                        <div id="time_unit_field" class="hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Time Unit</label>
                            <select name="time_unit"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                @foreach(\App\Models\Competition::getTimeUnits() as $value => $label)
                                    <option value="{{ $value }}" {{ old('time_unit', $competition->time_unit) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Lower is Better (for time-based) -->
                        <div id="lower_is_better_field" class="hidden">
                            <label class="flex items-center">
                                <input type="checkbox" name="lower_is_better" value="1" {{ old('lower_is_better', $competition->lower_is_better) ? 'checked' : '' }}
                                       class="rounded border-gray-300 mr-2">
                                <span class="text-sm text-gray-700">Lower score is better (e.g., for time-based competitions)</span>
                            </label>
                        </div>

                        <!-- Public Access -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_public" value="1" {{ old('is_public', $competition->is_public) ? 'checked' : '' }}
                                       class="rounded border-gray-300 mr-2">
                                <span class="text-sm text-gray-700">Make leaderboard publicly accessible</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <a href="{{ route('client.competitions.show', [$event, $competition]) }}"
                           class="flex-1 text-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-all">
                            Cancel
                        </a>
                        <button type="submit"
                                class="flex-1 px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                            <i class="fas fa-save mr-2"></i>Update Competition
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Show/hide fields based on scoring type
        document.getElementById('scoring_type').addEventListener('change', function() {
            const scoringType = this.value;
            const maxScoreField = document.getElementById('max_score_field');
            const timeUnitField = document.getElementById('time_unit_field');
            const lowerIsBetterField = document.getElementById('lower_is_better_field');

            if (scoringType === 'time') {
                maxScoreField.classList.add('hidden');
                timeUnitField.classList.remove('hidden');
                lowerIsBetterField.classList.remove('hidden');
            } else if (scoringType === 'points') {
                maxScoreField.classList.remove('hidden');
                timeUnitField.classList.add('hidden');
                lowerIsBetterField.classList.add('hidden');
            } else {
                maxScoreField.classList.add('hidden');
                timeUnitField.classList.add('hidden');
                lowerIsBetterField.classList.add('hidden');
            }
        });

        // Trigger on page load
        document.getElementById('scoring_type').dispatchEvent(new Event('change'));
    </script>
</x-app-layout>

