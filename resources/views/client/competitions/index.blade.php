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
                        <i class="fas fa-trophy mr-3"></i>Competitions
                    </h2>
                    <p class="text-gray-600">{{ $event->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('client.events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg font-medium transition-all" style="color: #f3f4f6;">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Event
                    </a>
                    <a href="{{ route('client.competitions.create', $event) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-plus mr-2"></i>
                        Create Competition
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

            <!-- Competitions List -->
            @if($competitions->isEmpty())
                <div class="bg-white rounded-xl shadow-md p-12 text-center border border-gray-200">
                    <i class="fas fa-trophy text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">No Competitions Yet</h3>
                    <p class="text-gray-500 mb-6">Create your first competition to start tracking scores and rankings.</p>
                    <a href="{{ route('client.competitions.create', $event) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg" style="color: #1f2937;">
                        <i class="fas fa-plus mr-2"></i>
                        Create First Competition
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($competitions as $competition)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all border-2 
                            @if($competition->is_published) border-green-300 @else border-gray-200 @endif">
                            <div class="p-6">
                                <!-- Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $competition->name }}</h3>
                                        @if($competition->description)
                                            <p class="text-sm text-gray-600">{{ Str::limit($competition->description, 100) }}</p>
                                        @endif
                                    </div>
                                    <div class="ml-3">
                                        @if($competition->is_published)
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-check-circle mr-1"></i>Published
                                            </span>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-clock mr-1"></i>Draft
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Info -->
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-chart-line w-5 mr-2"></i>
                                        <span class="font-medium">{{ ucfirst($competition->scoring_type) }} Scoring</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-users w-5 mr-2"></i>
                                        <span class="font-medium">{{ ucfirst($competition->competition_level) }} Competition</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-list-ol w-5 mr-2"></i>
                                        <span class="font-medium">{{ $competition->scores_count }} Score(s)</span>
                                    </div>
                                    @if($competition->is_public)
                                        <div class="flex items-center text-sm text-green-600">
                                            <i class="fas fa-globe w-5 mr-2"></i>
                                            <span class="font-medium">Public Leaderboard</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <a href="{{ route('client.competitions.show', [$event, $competition]) }}" 
                                       class="flex-1 text-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg font-semibold text-sm transition-all" style="color: #1f2937;">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    <a href="{{ route('client.competitions.edit', [$event, $competition]) }}" 
                                       class="flex-1 text-center px-4 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 rounded-lg font-semibold text-sm transition-all" style="color: #1f2937;">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</x-app-layout>

