<?php

namespace App\Services;

use App\Models\Bracket;
use App\Models\BracketMatch;
use App\Models\BracketSeed;
use App\Models\Competition;
use Illuminate\Support\Facades\DB;

class BracketService
{
    /**
     * Create a new bracket from a competition.
     */
    public function createBracket(Competition $competition): Bracket
    {
        // Get participants from competition scores
        $participants = $competition->scores()
            ->with('participant')
            ->get()
            ->map(function ($score) use ($competition) {
                return [
                    'id' => $score->participant_id,
                    'type' => $competition->competition_level === 'team' ? 'team' : 'participant',
                    'name' => $competition->competition_level === 'team' 
                        ? ($score->participant->team_name ?? $score->participant->name)
                        : $score->participant->name,
                ];
            })
            ->values()
            ->toArray();

        $participantCount = count($participants);
        
        if ($participantCount < 2) {
            throw new \InvalidArgumentException('At least 2 participants are required to create a bracket.');
        }

        $totalRounds = (int) ceil(log($participantCount, 2));

        // Create the bracket
        $bracket = Bracket::create([
            'competition_id' => $competition->id,
            'total_participants' => $participantCount,
            'total_rounds' => $totalRounds,
            'is_published' => false,
            'settings' => [
                'allow_manual_editing' => true,
                'show_scores' => true,
            ],
        ]);

        return $bracket;
    }

    /**
     * Generate matches for a bracket based on seeds.
     */
    public function generateMatches(Bracket $bracket, array $seeds): void
    {
        DB::transaction(function () use ($bracket, $seeds) {
            // Clear existing matches
            $bracket->matches()->delete();

            $totalRounds = $bracket->total_rounds;
            $totalParticipants = count($seeds);

            // Calculate matches per round
            $matchesInRound = [];
            for ($round = 1; $round <= $totalRounds; $round++) {
                $matchesInRound[$round] = (int) pow(2, $totalRounds - $round);
            }

            // Create all matches for all rounds
            $allMatches = [];
            $matchId = 1;

            for ($round = 1; $round <= $totalRounds; $round++) {
                for ($matchNum = 1; $matchNum <= $matchesInRound[$round]; $matchNum++) {
                    $position = ($matchNum - 1) * 2;
                    
                    $match = [
                        'id' => $matchId,
                        'bracket_id' => $bracket->id,
                        'round_number' => $round,
                        'match_number' => $matchNum,
                        'position' => $position,
                        'participant1_id' => null,
                        'participant1_type' => null,
                        'participant1_name' => null,
                        'participant2_id' => null,
                        'participant2_type' => null,
                        'participant2_name' => null,
                        'winner_id' => null,
                        'winner_type' => null,
                        'score1' => null,
                        'score2' => null,
                        'is_bye' => false,
                        'next_match_id' => null,
                        'status' => 'pending',
                        'played_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $allMatches[$matchId] = $match;
                    $matchId++;
                }
            }

            // Link matches to next round
            foreach ($allMatches as $id => $match) {
                if ($match['round_number'] < $totalRounds) {
                    $nextMatchId = $this->calculateNextMatchPosition(
                        $match['round_number'],
                        $match['match_number'],
                        $totalRounds
                    );
                    $allMatches[$id]['next_match_id'] = $nextMatchId;
                }
            }

            // Assign participants to first round matches
            $firstRoundMatches = array_filter($allMatches, function ($match) {
                return $match['round_number'] === 1;
            });

            $seedIndex = 0;
            foreach ($firstRoundMatches as $matchId => $match) {
                // Assign participant 1
                if (isset($seeds[$seedIndex])) {
                    $allMatches[$matchId]['participant1_id'] = $seeds[$seedIndex]['participant_id'];
                    $allMatches[$matchId]['participant1_type'] = $seeds[$seedIndex]['participant_type'];
                    $allMatches[$matchId]['participant1_name'] = $seeds[$seedIndex]['participant_name'];
                }
                $seedIndex++;

                // Assign participant 2
                if (isset($seeds[$seedIndex])) {
                    $allMatches[$matchId]['participant2_id'] = $seeds[$seedIndex]['participant_id'];
                    $allMatches[$matchId]['participant2_type'] = $seeds[$seedIndex]['participant_type'];
                    $allMatches[$matchId]['participant2_name'] = $seeds[$seedIndex]['participant_name'];
                }
                $seedIndex++;
            }

            // Insert all matches
            BracketMatch::insert(array_values($allMatches));
        });
    }

    /**
     * Get the bracket structure organized by rounds.
     */
    public function getBracketStructure(Bracket $bracket): array
    {
        $matches = $bracket->matches()
            ->orderBy('round_number')
            ->orderBy('match_number')
            ->get();

        $rounds = [];
        
        foreach ($matches as $match) {
            $roundNumber = $match->round_number;
            
            if (!isset($rounds[$roundNumber])) {
                $rounds[$roundNumber] = [
                    'round_number' => $roundNumber,
                    'round_name' => $this->getRoundName($roundNumber, $bracket->total_rounds),
                    'matches' => [],
                ];
            }

            $rounds[$roundNumber]['matches'][] = [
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
        }

        return array_values($rounds);
    }

    /**
     * Calculate the next match ID based on current round and position.
     */
    private function calculateNextMatchPosition(int $currentRound, int $currentMatchNumber, int $totalRounds): int
    {
        // Calculate how many matches exist before the next round
        $matchesBeforeNextRound = 0;
        for ($round = 1; $round < $currentRound + 1; $round++) {
            $matchesBeforeNextRound += (int) pow(2, $totalRounds - $round);
        }

        // The next match number in the next round
        $nextMatchNumber = (int) ceil($currentMatchNumber / 2);
        
        // Calculate the match ID
        return $matchesBeforeNextRound + $nextMatchNumber;
    }

    /**
     * Advance the winner of a match to the next round.
     */
    public function advanceWinner(BracketMatch $match, int $winnerId, string $winnerType, ?string $score1 = null, ?string $score2 = null): void
    {
        // Validate that winner is one of the participants
        if ($winnerId !== $match->participant1_id && $winnerId !== $match->participant2_id) {
            throw new \InvalidArgumentException('Winner must be one of the match participants.');
        }

        // Validate that both participants are present
        if (!$match->participant1_id || !$match->participant2_id) {
            throw new \InvalidArgumentException('Both participants must be present to determine a winner.');
        }

        DB::transaction(function () use ($match, $winnerId, $winnerType, $score1, $score2) {
            // Update match with winner and scores
            $match->update([
                'winner_id' => $winnerId,
                'winner_type' => $winnerType,
                'score1' => $score1,
                'score2' => $score2,
                'status' => 'completed',
                'played_at' => now(),
            ]);

            // Get winner name
            $winnerName = $winnerId === $match->participant1_id 
                ? $match->participant1_name 
                : $match->participant2_name;

            // Advance winner to next match if not final
            if ($match->next_match_id) {
                $nextMatch = BracketMatch::find($match->next_match_id);
                
                if ($nextMatch) {
                    // Determine which slot in the next match
                    // Odd match numbers (1, 3, 5...) go to participant1
                    // Even match numbers (2, 4, 6...) go to participant2
                    if ($match->match_number % 2 === 1) {
                        $nextMatch->update([
                            'participant1_id' => $winnerId,
                            'participant1_type' => $winnerType,
                            'participant1_name' => $winnerName,
                        ]);
                    } else {
                        $nextMatch->update([
                            'participant2_id' => $winnerId,
                            'participant2_type' => $winnerType,
                            'participant2_name' => $winnerName,
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Regenerate the bracket with new seeding.
     */
    public function regenerateBracket(Bracket $bracket, array $newSeeds): void
    {
        DB::transaction(function () use ($bracket, $newSeeds) {
            // Delete existing matches
            $bracket->matches()->delete();

            // Preserve bracket settings
            $settings = $bracket->settings ?? [
                'allow_manual_editing' => true,
                'show_scores' => true,
            ];

            // Update bracket with new participant count and recalculate rounds if needed
            $participantCount = count($newSeeds);
            $totalRounds = (int) ceil(log($participantCount, 2));

            $bracket->update([
                'total_participants' => $participantCount,
                'total_rounds' => $totalRounds,
                'settings' => $settings,
            ]);

            // Regenerate matches with new seeding
            $this->generateMatches($bracket, $newSeeds);
        });
    }

    /**
     * Reset the bracket by clearing all match results.
     */
    public function resetBracket(Bracket $bracket): void
    {
        DB::transaction(function () use ($bracket) {
            // Get all matches ordered by round (descending) to reset from end to start
            $matches = $bracket->matches()
                ->orderBy('round_number', 'desc')
                ->get();

            foreach ($matches as $match) {
                // Preserve first round participants, clear others
                if ($match->round_number === 1) {
                    // Keep participants but clear results
                    $match->update([
                        'winner_id' => null,
                        'winner_type' => null,
                        'score1' => null,
                        'score2' => null,
                        'status' => $match->is_bye ? 'completed' : 'pending',
                        'played_at' => null,
                    ]);
                } else {
                    // Clear all data for subsequent rounds
                    $match->update([
                        'participant1_id' => null,
                        'participant1_type' => null,
                        'participant1_name' => null,
                        'participant2_id' => null,
                        'participant2_type' => null,
                        'participant2_name' => null,
                        'winner_id' => null,
                        'winner_type' => null,
                        'score1' => null,
                        'score2' => null,
                        'status' => 'pending',
                        'played_at' => null,
                    ]);
                }
            }

            // Re-process byes if any exist
            $byeMatches = $bracket->matches()
                ->where('is_bye', true)
                ->where('round_number', 1)
                ->get();

            foreach ($byeMatches as $byeMatch) {
                // Auto-advance the non-bye participant
                $this->autoAdvanceFromBye($byeMatch);
            }
        });
    }

    /**
     * Auto-advance participant from a bye match.
     */
    private function autoAdvanceFromBye(BracketMatch $match): void
    {
        $hasByeInSlot1 = $match->participant1_name === 'BYE';
        $hasByeInSlot2 = $match->participant2_name === 'BYE';

        if (!$hasByeInSlot1 && !$hasByeInSlot2) {
            return;
        }

        // Determine advancing participant
        $advancingId = $hasByeInSlot1 ? $match->participant2_id : $match->participant1_id;
        $advancingType = $hasByeInSlot1 ? $match->participant2_type : $match->participant1_type;
        $advancingName = $hasByeInSlot1 ? $match->participant2_name : $match->participant1_name;

        // Advance to next match
        if ($match->next_match_id) {
            $nextMatch = BracketMatch::find($match->next_match_id);
            
            if ($nextMatch) {
                if ($match->match_number % 2 === 1) {
                    $nextMatch->update([
                        'participant1_id' => $advancingId,
                        'participant1_type' => $advancingType,
                        'participant1_name' => $advancingName,
                    ]);
                } else {
                    $nextMatch->update([
                        'participant2_id' => $advancingId,
                        'participant2_type' => $advancingType,
                        'participant2_name' => $advancingName,
                    ]);
                }
            }
        }
    }

    /**
     * Get the round name based on round number and total rounds.
     */
    private function getRoundName(int $roundNumber, int $totalRounds): string
    {
        $roundsFromEnd = $totalRounds - $roundNumber;

        return match ($roundsFromEnd) {
            0 => 'Final',
            1 => 'Semi Final',
            2 => 'Quarter Final',
            default => 'Round of ' . (int) pow(2, $roundsFromEnd + 1),
        };
    }
}
