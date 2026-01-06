<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $competition->name }} - Leaderboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta http-equiv="refresh" content="30"> <!-- Auto-refresh every 30 seconds -->
</head>
<body class="bg-gradient-to-br from-yellow-50 via-amber-50 to-orange-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-6">
                <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-20 w-20 object-contain">
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-1">{{ $event->name }}</h2>
            <h3 class="text-4xl font-bold text-orange-500 mb-2">
                <i class="fas fa-trophy mr-2"></i>{{ $competition->name }}
            </h3>
            <p class="text-lg text-gray-600">
                {{ ucfirst($competition->competition_level) }} Competition • {{ ucfirst($competition->scoring_type) }} Scoring
            </p>
        </div>

        <!-- Leaderboard -->
        <div class="max-w-4xl mx-auto">
            @if($leaderboard->isEmpty())
                <div class="bg-white rounded-xl shadow-lg p-12 text-center border-2 border-yellow-300">
                    <i class="fas fa-trophy text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">No Scores Yet</h3>
                    <p class="text-gray-500">The leaderboard will be updated as scores are recorded.</p>
                </div>
            @else
                <!-- Top 3 Podium -->
                @if($leaderboard->count() >= 3)
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <!-- 2nd Place -->
                        <div class="text-center pt-12">
                            <div class="bg-gradient-to-br from-gray-300 to-gray-400 rounded-xl p-6 shadow-lg transform hover:scale-105 transition-all">
                                <div class="text-6xl mb-2">🥈</div>
                                <h4 class="text-xl font-bold text-gray-800 mb-1">{{ $leaderboard[1]->display_name }}</h4>
                                <p class="text-3xl font-bold text-gray-700">{{ $leaderboard[1]->formatted_score }}</p>
                                <p class="text-sm text-gray-600 mt-2">2nd Place</p>
                            </div>
                        </div>

                        <!-- 1st Place -->
                        <div class="text-center">
                            <div class="bg-gradient-to-br from-yellow-300 to-yellow-500 rounded-xl p-8 shadow-2xl transform hover:scale-105 transition-all border-4 border-yellow-600">
                                <div class="text-8xl mb-2">🏆</div>
                                <h4 class="text-2xl font-bold text-gray-900 mb-1">{{ $leaderboard[0]->display_name }}</h4>
                                <p class="text-4xl font-bold text-gray-900">{{ $leaderboard[0]->formatted_score }}</p>
                                <p class="text-lg text-gray-800 mt-2 font-semibold">CHAMPION</p>
                            </div>
                        </div>

                        <!-- 3rd Place -->
                        <div class="text-center pt-12">
                            <div class="bg-gradient-to-br from-orange-300 to-orange-400 rounded-xl p-6 shadow-lg transform hover:scale-105 transition-all">
                                <div class="text-6xl mb-2">🥉</div>
                                <h4 class="text-xl font-bold text-gray-800 mb-1">{{ $leaderboard[2]->display_name }}</h4>
                                <p class="text-3xl font-bold text-gray-700">{{ $leaderboard[2]->formatted_score }}</p>
                                <p class="text-sm text-gray-600 mt-2">3rd Place</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Full Leaderboard Table -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-2 border-yellow-300">
                    <div class="bg-gradient-to-r from-yellow-400 to-amber-400 p-4">
                        <h3 class="text-2xl font-bold text-white text-center">
                            <i class="fas fa-list-ol mr-2"></i>Full Rankings
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100 border-b-2 border-gray-300">
                                    <th class="px-6 py-4 text-left font-bold text-gray-800">Rank</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-800">
                                        {{ $competition->competition_level === 'individual' ? 'Participant' : 'Team/Group' }}
                                    </th>
                                    <th class="px-6 py-4 text-center font-bold text-gray-800">Score</th>
                                    @if($leaderboard->where('time_minutes', '!=', null)->count() > 0)
                                        <th class="px-6 py-4 text-center font-bold text-gray-800">Time</th>
                                    @endif
                                    @if($leaderboard->where('notes', '!=', null)->count() > 0)
                                        <th class="px-6 py-4 text-left font-bold text-gray-800">Notes</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leaderboard as $index => $score)
                                    <tr class="border-b hover:bg-gray-50 transition-colors
                                        @if($index === 0) bg-yellow-50
                                        @elseif($index === 1) bg-gray-50
                                        @elseif($index === 2) bg-orange-50
                                        @endif">
                                        <td class="px-6 py-4">
                                            @if($index === 0)
                                                <span class="inline-flex items-center justify-center w-10 h-10 bg-yellow-400 text-white rounded-full font-bold text-lg">
                                                    <i class="fas fa-trophy"></i>
                                                </span>
                                            @elseif($index === 1)
                                                <span class="inline-flex items-center justify-center w-10 h-10 bg-gray-400 text-white rounded-full font-bold text-lg">
                                                    <i class="fas fa-medal"></i>
                                                </span>
                                            @elseif($index === 2)
                                                <span class="inline-flex items-center justify-center w-10 h-10 bg-orange-400 text-white rounded-full font-bold text-lg">
                                                    <i class="fas fa-award"></i>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center w-10 h-10 bg-blue-100 text-blue-800 rounded-full font-bold text-lg">
                                                    {{ $score->rank }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-lg font-bold text-gray-800">{{ $score->display_name }}</p>
                                            @if($competition->competition_level === 'individual' && $score->participant)
                                                <p class="text-sm text-gray-600">{{ $score->participant->department }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-2xl font-bold text-purple-600">{{ $score->formatted_score }}</span>
                                        </td>
                                        @if($leaderboard->where('time_minutes', '!=', null)->count() > 0)
                                            <td class="px-6 py-4 text-center">
                                                @if($score->formatted_time)
                                                    <span class="text-lg font-semibold text-blue-600">
                                                        <i class="fas fa-clock mr-1"></i>{{ $score->formatted_time }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        @endif
                                        @if($leaderboard->where('notes', '!=', null)->count() > 0)
                                            <td class="px-6 py-4 text-gray-600">{{ $score->notes ?? '-' }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Last Updated -->
                <div class="text-center mt-6 text-gray-600">
                    <p class="text-sm">
                        <i class="fas fa-sync-alt mr-1"></i>
                        Last updated: {{ now()->format('F j, Y g:i A') }} • Auto-refreshes every 30 seconds
                    </p>
                </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="text-center mt-8">
            <a href="{{ route('leaderboard.index', $event->slug) }}" 
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to All Competitions
            </a>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-600">
            <p class="text-sm">Powered by KANIKI Event Management System</p>
        </div>
    </div>
</body>
</html>

