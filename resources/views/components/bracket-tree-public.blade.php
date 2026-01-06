@props(['bracketStructure', 'bracket'])

<div class="bracket-container overflow-x-auto">
    <div class="bracket-tree inline-flex gap-8 p-4 min-w-full">
        @foreach($bracketStructure as $roundIndex => $round)
            <div class="bracket-round flex flex-col justify-around min-w-[250px]">
                <!-- Round Header -->
                <div class="round-header text-center mb-6 sticky top-0 bg-white z-10 py-2">
                    <h4 class="text-lg font-bold text-gray-800">
                        {{ $round['round_name'] }}
                    </h4>
                    <p class="text-sm text-gray-500">Round {{ $round['round_number'] }}</p>
                </div>
                
                <!-- Matches in this round -->
                <div class="matches-container flex flex-col justify-around gap-4" style="flex: 1;">
                    @foreach($round['matches'] as $match)
                        <div class="match-wrapper relative">
                            <x-bracket-match-public 
                                :match="$match" 
                                :bracket="$bracket"
                                :isLastRound="$roundIndex === count($bracketStructure) - 1"
                            />
                            
                            <!-- Connector line to next match -->
                            @if($roundIndex < count($bracketStructure) - 1)
                                <div class="connector absolute left-full top-1/2 w-8 h-0.5 bg-gray-300"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .bracket-container {
        background: linear-gradient(to bottom, #f9fafb 0%, #ffffff 100%);
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .bracket-tree {
        position: relative;
    }
    
    .bracket-round {
        position: relative;
    }
    
    .match-wrapper {
        margin: 1rem 0;
    }
    
    /* Connector lines between rounds */
    .connector {
        z-index: 0;
    }
    
    /* Vertical connectors for bracket structure */
    .bracket-round:not(:last-child) .match-wrapper:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 100%;
        top: 50%;
        width: 2rem;
        height: 1px;
        background-color: #d1d5db;
    }
    
    /* Responsive adjustments for mobile */
    @media (max-width: 768px) {
        .bracket-round {
            min-width: 180px;
        }
        
        .match-wrapper {
            margin: 0.5rem 0;
        }
        
        .bracket-tree {
            gap: 1rem;
        }
    }
    
    /* Smooth scrolling */
    .bracket-container {
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Custom scrollbar */
    .bracket-container::-webkit-scrollbar {
        height: 10px;
    }
    
    .bracket-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .bracket-container::-webkit-scrollbar-thumb {
        background: #fb923c;
        border-radius: 10px;
    }
    
    .bracket-container::-webkit-scrollbar-thumb:hover {
        background: #f97316;
    }
</style>
