<?php

namespace App\Services;

use App\Models\BracketMatch;
use App\Models\BracketSeed;

class ByeHandler
{
    /**
     * Calculate the number of byes needed for a given participant count.
     */
    public function calculateByes(int $participantCount): int
    {
        if ($participantCount < 2) {
            return 0;
        }

        $nextPowerOfTwo = $this->getNextPowerOfTwo($participantCount);
        
        return $nextPowerOfTwo - $participantCount;
    }

    /**
     * Distribute byes to top seeds and return modified seed array.
     */
    public function distributeByes(array $seeds, int $byeCount): array
    {
        if ($byeCount === 0) {
            return $seeds;
        }

        $nextPowerOfTwo = $this->getNextPowerOfTwo(count($seeds));
        
        // Create a full bracket with byes
        $fullBracket = [];
        
        // Add actual participants
        foreach ($seeds as $seed) {
            $fullBracket[] = $seed;
        }
        
        // Add bye placeholders for top seeds
        for ($i = 0; $i < $byeCount; $i++) {
            $fullBracket[] = [
                'bracket_id' => $seeds[0]['bracket_id'] ?? null,
                'participant_id' => null,
                'participant_type' => null,
                'participant_name' => 'BYE',
                'seed_position' => count($seeds) + $i + 1,
                'is_bye' => true,
            ];
        }

        // Reorder to distribute byes evenly (top seeds get byes)
        // Standard tournament seeding with byes distributed to top seeds
        $reordered = [];
        $participantIndex = 0;
        $byeIndex = count($seeds);
        
        // Distribute byes to top seeds in alternating pattern
        for ($i = 0; $i < $nextPowerOfTwo; $i++) {
            if ($i < $byeCount && $i % 2 === 0) {
                // Give bye to top seed
                $reordered[] = $fullBracket[$participantIndex];
                $participantIndex++;
                $reordered[] = $fullBracket[$byeIndex];
                $byeIndex++;
                $i++; // Skip next iteration since we added two
            } else {
                // Regular matchup
                if ($participantIndex < count($seeds)) {
                    $reordered[] = $fullBracket[$participantIndex];
                    $participantIndex++;
                }
            }
        }

        return $reordered;
    }

    /**
     * Assign a bye to a match and auto-advance the participant.
     */
    public function assignByeToMatch(BracketMatch $match, BracketSeed $seed): void
    {
        // Determine which participant slot has the bye
        $hasByeInSlot1 = $match->participant1_name === 'BYE';
        $hasByeInSlot2 = $match->participant2_name === 'BYE';

        if (!$hasByeInSlot1 && !$hasByeInSlot2) {
            return; // No bye in this match
        }

        // Mark match as bye
        $match->update([
            'is_bye' => true,
            'status' => 'completed',
        ]);

        // Auto-advance the non-bye participant
        if ($hasByeInSlot1) {
            // Participant 2 advances
            $this->advanceParticipant(
                $match,
                $match->participant2_id,
                $match->participant2_type,
                $match->participant2_name
            );
        } else {
            // Participant 1 advances
            $this->advanceParticipant(
                $match,
                $match->participant1_id,
                $match->participant1_type,
                $match->participant1_name
            );
        }
    }

    /**
     * Advance a participant to the next match.
     */
    private function advanceParticipant(
        BracketMatch $match,
        ?int $participantId,
        ?string $participantType,
        ?string $participantName
    ): void {
        if (!$match->next_match_id) {
            return; // This is the final match
        }

        $nextMatch = BracketMatch::find($match->next_match_id);
        
        if (!$nextMatch) {
            return;
        }

        // Determine which slot in the next match this participant goes to
        // Even match numbers go to participant1, odd to participant2
        if ($match->match_number % 2 === 1) {
            $nextMatch->update([
                'participant1_id' => $participantId,
                'participant1_type' => $participantType,
                'participant1_name' => $participantName,
            ]);
        } else {
            $nextMatch->update([
                'participant2_id' => $participantId,
                'participant2_type' => $participantType,
                'participant2_name' => $participantName,
            ]);
        }
    }

    /**
     * Get the next power of two greater than or equal to the given number.
     */
    private function getNextPowerOfTwo(int $number): int
    {
        if ($number < 2) {
            return 2;
        }

        return (int) pow(2, ceil(log($number, 2)));
    }
}
