<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>{{ $competition->name }} - Tournament Bracket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta http-equiv="refresh" content="30"> <!-- Auto-refresh every 30 seconds for live updates -->
    <style>
        /* Mobile-specific styles */
        @media (max-width: 768px) {
            body {
                font-size: 14px;
            }
            
            .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            
            /* Enable smooth horizontal scrolling on mobile */
            .bracket-scroll-hint {
                display: block;
                text-align: center;
                padding: 0.5rem;
                background: rgba(251, 146, 60, 0.1);
                border-radius: 0.5rem;
                margin-bottom: 1rem;
                animation: pulse 2s infinite;
            }
            
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
        }
        
        @media (min-width: 769px) {
            .bracket-scroll-hint {
                display: none;
            }
        }
        
        /* Touch-friendly scrolling */
        .bracket-container {
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-yellow-50 via-amber-50 to-orange-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-6 md:mb-8">
            <div class="flex items-center justify-center mb-4 md:mb-6">
                <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-16 w-16 md:h-20 md:w-20 object-contain">
            </div>
            <h2 class="text-xl md:text-3xl font-bold text-gray-800 mb-1 px-2">{{ $event->name }}</h2>
            <div class="flex items-center justify-center gap-2 md:gap-3 mb-2 px-2 flex-wrap">
                <h3 class="text-2xl md:text-4xl font-bold text-orange-500">
                    <i class="fas fa-sitemap mr-2"></i>{{ $competition->name }}
                </h3>
                @if($isComplete)
                    <span class="inline-flex items-center px-3 md:px-4 py-1 md:py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full font-bold text-xs md:text-sm shadow-lg">
                        <i class="fas fa-check-circle mr-1 md:mr-2"></i>COMPLETE
                    </span>
                @endif
            </div>
            <p class="text-sm md:text-lg text-gray-600 px-2">
                Tournament Bracket • {{ ucfirst($competition->competition_level) }} Competition
            </p>
        </div>

        <!-- Bracket Info -->
        <div class="max-w-6xl mx-auto mb-6 md:mb-8">
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 border-2 border-yellow-300">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                    <div class="text-center">
                        <p class="text-xs md:text-sm text-gray-600 mb-1">Total Participants</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-800">{{ $bracket->total_participants }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs md:text-sm text-gray-600 mb-1">Total Rounds</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-800">{{ $bracket->total_rounds }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs md:text-sm text-gray-600 mb-1">Status</p>
                        <p class="text-lg md:text-2xl font-bold {{ $isComplete ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $isComplete ? 'Complete' : 'In Progress' }}
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-xs md:text-sm text-gray-600 mb-1">Live Updates</p>
                        <p class="text-lg md:text-2xl font-bold text-blue-600">
                            <i class="fas fa-sync-alt"></i>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Winner Display -->
        @if($isComplete && $winner)
            <div class="max-w-4xl mx-auto mb-6 md:mb-8">
                <div class="bg-gradient-to-r from-yellow-400 to-amber-500 rounded-xl p-4 md:p-8 shadow-2xl border-2 md:border-4 border-yellow-600">
                    <div class="text-center">
                        <i class="fas fa-trophy text-5xl md:text-7xl text-gray-800 mb-3 md:mb-4"></i>
                        <h3 class="text-2xl md:text-4xl font-bold text-gray-800 mb-2">Tournament Champion</h3>
                        <p class="text-3xl md:text-5xl font-extrabold text-gray-900 break-words px-2">{{ $winner['name'] }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Bracket Tree -->
        <div class="max-w-full mx-auto">
            <div class="bg-white rounded-xl shadow-lg p-3 md:p-6 border-2 border-yellow-300">
                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6 text-center">
                    <i class="fas fa-project-diagram mr-2"></i>Tournament Bracket
                </h3>
                
                <!-- Mobile scroll hint -->
                <div class="bracket-scroll-hint">
                    <i class="fas fa-hand-point-right mr-2"></i>
                    <span class="text-sm text-gray-700">Swipe left/right to view bracket</span>
                    <i class="fas fa-hand-point-left ml-2"></i>
                </div>
                
                <x-bracket-tree-public :bracketStructure="$bracketStructure" :bracket="$bracket" />
            </div>
        </div>

        <!-- Last Updated -->
        <div class="text-center mt-6 md:mt-8 text-gray-600 px-2">
            <p class="text-xs md:text-sm">
                <i class="fas fa-sync-alt mr-1"></i>
                Last updated: {{ now()->format('M j, Y g:i A') }}
            </p>
            <p class="text-xs md:text-sm mt-1">
                Auto-refreshes every 30 seconds
            </p>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-6 md:mt-8">
            <a href="{{ route('leaderboard.index', $event->slug) }}" 
               class="inline-flex items-center px-4 md:px-6 py-2 md:py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-lg font-semibold transition-all shadow-md hover:shadow-lg text-sm md:text-base">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Event
            </a>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 md:mt-12 text-gray-600 px-2">
            <p class="text-xs md:text-sm">Powered by KANIKI Event Management System</p>
        </div>
    </div>
</body>
</html>
