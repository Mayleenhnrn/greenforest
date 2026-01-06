@props(['match', 'bracket', 'isLastRound' => false])

@php
    // Handle both array and object formats
    $matchData = is_array($match) ? $match : [
        'match_id' => $match->id,
        'match_number' => $match->match_number,
        'participant1' => [
            'id' => $match->participant1_id,
            'type' => $match->participant1_type,
            'name' => $match->getParticipant1DisplayName(),
        ],
        'participant2' => [
            'id' => $match->participant2_id,
            'type' => $match->participant2_type,
            'name' => $match->getParticipant2DisplayName(),
        ],
        'winner' => [
            'id' => $match->winner_id,
            'type' => $match->winner_type,
        ],
        'score1' => $match->score1,
        'score2' => $match->score2,
        'is_bye' => $match->is_bye,
        'status' => $match->status,
        'played_at' => $match->played_at,
    ];
    
    $statusColors = [
        'pending' => 'border-gray-300 bg-white',
        'in_progress' => 'border-blue-400 bg-blue-50',
        'completed' => 'border-green-400 bg-green-50'
    ];
    
    $statusColor = $statusColors[$matchData['status']] ?? $statusColors['pending'];
    
    // Determine if this is a bye match
    $isBye = $matchData['is_bye'];
    
    // Get participant display names
    $participant1Name = $matchData['participant1']['name'];
    $participant2Name = $matchData['participant2']['name'];
    
    // Get seed numbers if available
    $participant1Seed = null;
    $participant2Seed = null;
    
    if ($matchData['participant1']['id']) {
        $seed1 = $bracket->seeds()->where('participant_id', $matchData['participant1']['id'])->first();
        $participant1Seed = $seed1 ? $seed1->seed_position : null;
    }
    
    if ($matchData['participant2']['id']) {
        $seed2 = $bracket->seeds()->where('participant_id', $matchData['participant2']['id'])->first();
        $participant2Seed = $seed2 ? $seed2->seed_position : null;
    }
    
    // Check if participants are winners
    $participant1IsWinner = $matchData['winner']['id'] && $matchData['winner']['id'] === $matchData['participant1']['id'];
    $participant2IsWinner = $matchData['winner']['id'] && $matchData['winner']['id'] === $matchData['participant2']['id'];
@endphp

<div class="match-card border-2 {{ $statusColor }} rounded-lg shadow-md hover:shadow-lg transition-all {{ $matchData['status'] === 'pending' && !$isBye ? 'cursor-pointer hover:border-blue-500' : '' }}"
     @if($matchData['status'] === 'pending' && !$isBye && $participant1Name !== 'TBD' && $participant2Name !== 'TBD')
         onclick="openMatchModal({{ $matchData['match_id'] }}, '{{ addslashes($participant1Name) }}', {{ $participant1Seed ?? 'null' }}, '{{ addslashes($participant2Name) }}', {{ $participant2Seed ?? 'null' }})"
     @endif>
    
    <!-- Match Header -->
    <div class="match-header bg-gray-100 px-3 py-2 border-b border-gray-300 flex justify-between items-center">
        <span class="text-xs font-semibold text-gray-600">Match {{ $matchData['match_number'] }}</span>
        
        @if($isBye)
            <span class="text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full font-semibold">
                <i class="fas fa-forward mr-1"></i>BYE
            </span>
        @elseif($matchData['status'] === 'completed')
            <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded-full font-semibold">
                <i class="fas fa-check mr-1"></i>Complete
            </span>
        @elseif($matchData['status'] === 'in_progress')
            <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full font-semibold">
                <i class="fas fa-play mr-1"></i>In Progress
            </span>
        @else
            <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full font-semibold">
                <i class="fas fa-clock mr-1"></i>Pending
            </span>
        @endif
    </div>
    
    <!-- Participants -->
    <div class="match-participants">
        <!-- Participant 1 -->
        <div class="participant flex items-center justify-between px-3 py-3 border-b border-gray-200 {{ $participant1IsWinner ? 'bg-green-100 font-bold' : '' }}">
            <div class="flex items-center flex-1">
                @if($participant1Seed)
                    <span class="seed-badge inline-flex items-center justify-center w-6 h-6 bg-blue-500 text-white rounded-full text-xs font-bold mr-2">
                        {{ $participant1Seed }}
                    </span>
                @endif
                <span class="participant-name text-sm {{ $participant1Name === 'TBD' ? 'text-gray-400 italic' : 'text-gray-800' }}">
                    {{ $participant1Name }}
                </span>
            </div>
            
            @if($matchData['score1'])
                <span class="score text-sm font-bold text-gray-700 ml-2">{{ $matchData['score1'] }}</span>
            @endif
            
            @if($participant1IsWinner)
                <i class="fas fa-trophy text-yellow-500 ml-2"></i>
            @endif
        </div>
        
        <!-- Participant 2 -->
        <div class="participant flex items-center justify-between px-3 py-3 {{ $participant2IsWinner ? 'bg-green-100 font-bold' : '' }}">
            <div class="flex items-center flex-1">
                @if($participant2Seed)
                    <span class="seed-badge inline-flex items-center justify-center w-6 h-6 bg-blue-500 text-white rounded-full text-xs font-bold mr-2">
                        {{ $participant2Seed }}
                    </span>
                @endif
                <span class="participant-name text-sm {{ $participant2Name === 'TBD' ? 'text-gray-400 italic' : 'text-gray-800' }}">
                    {{ $participant2Name }}
                </span>
            </div>
            
            @if($matchData['score2'])
                <span class="score text-sm font-bold text-gray-700 ml-2">{{ $matchData['score2'] }}</span>
            @endif
            
            @if($participant2IsWinner)
                <i class="fas fa-trophy text-yellow-500 ml-2"></i>
            @endif
        </div>
    </div>
    
    <!-- Match Footer (for final match) -->
    @if($isLastRound && $matchData['status'] === 'completed')
        <div class="match-footer bg-yellow-100 px-3 py-2 border-t border-yellow-300 text-center">
            <span class="text-xs font-bold text-yellow-800">
                <i class="fas fa-crown mr-1"></i>CHAMPION
            </span>
        </div>
    @endif
</div>

<style>
    .match-card {
        min-width: 220px;
        max-width: 280px;
    }
    
    .participant:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }
    
    .seed-badge {
        flex-shrink: 0;
    }
    
    .participant-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    @media (max-width: 768px) {
        .match-card {
            min-width: 180px;
            max-width: 220px;
        }
        
        .participant-name {
            font-size: 0.75rem;
        }
    }
</style>
