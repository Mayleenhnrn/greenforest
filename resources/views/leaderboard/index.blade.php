<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboards - {{ $event->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-yellow-50 via-amber-50 to-orange-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="flex items-center justify-center mb-6">
                <img src="{{ asset('images/KANIKI-logo.png') }}" alt="KANIKI Logo" class="h-20 w-20 object-contain">
            </div>
            <h2 class="text-4xl font-bold text-gray-800 mb-2">{{ $event->name }}</h2>
            <p class="text-xl text-gray-600">Competition Leaderboards</p>
        </div>

        <!-- Competitions Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach($competitions as $competition)
                <a href="{{ route('leaderboard.show', [$event->slug, $competition->id]) }}" 
                   class="block bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-1 border-2 border-yellow-300 overflow-hidden">
                    <div class="bg-gradient-to-r from-yellow-400 to-amber-400 p-4">
                        <h3 class="text-2xl font-bold text-white text-center">
                            <i class="fas fa-trophy mr-2"></i>{{ $competition->name }}
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($competition->description)
                            <p class="text-gray-600 mb-4">{{ Str::limit($competition->description, 100) }}</p>
                        @endif
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-chart-line w-5 mr-2"></i>
                                <span>{{ ucfirst($competition->scoring_type) }} Scoring</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-users w-5 mr-2"></i>
                                <span>{{ ucfirst($competition->competition_level) }} Competition</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-list-ol w-5 mr-2"></i>
                                <span>{{ $competition->scores_count }} Entries</span>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg font-semibold">
                                View Leaderboard <i class="fas fa-arrow-right ml-2"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-600">
            <p class="text-sm">Powered by KANIKI Event Management System</p>
        </div>
    </div>
</body>
</html>

