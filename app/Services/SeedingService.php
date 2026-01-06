<?php

namespace App\Services;

use App\Models\Bracket;
use App\Models\BracketSeed;
use App\Models\Competition;
use Illuminate\Support\Facades\DB;

class SeedingService
{
    /**
     * Get default seeding from competition participants.
     */
    public function getDefaultSeeding(Competition $competition): array
    {
        // Get participants ordered by rank (from competition scores)
        $scores = $competition->scores()
            ->with('participant')
            ->orderBy('rank', 'asc')
            ->get();

        $participants = [];
        
        foreach ($scores as $index => $score) {
            $participants[] = [
                'participant_id' => $score->participant_id,
                'participant_type' => $competition->competition_level === 'team' ? 'team' : 'participant',
                'participant_name' => $competition->competition_level === 'team' 
                    ? ($score->participant->team_name ?? $score->participant->name)
                    : $score->participant->name,
                'seed_position' => $index + 1,
            ];
        }

        return $participants;
    }

    /**
     * Apply standard tournament seeding algorithm.
     */
    public function applyStandardSeeding(array $participants): array
    {
        $count = count($participants);
        
        if ($count < 2) {
            return $participants;
        }

        // Get standard seed pairings
        $pairings = $this->getStandardSeedPairings($count);
        
        // Reorder participants based on standard seeding
        $seeded = [];
        
        foreach ($pairings as $pairing) {
            foreach ($pairing as $seedPosition) {
                if ($seedPosition <= $count) {
                    // Find participant with this seed position
                    $participant = collect($participants)->firstWhere('seed_position', $seedPosition);
                    if ($participant) {
                        $seeded[] = $participant;
                    }
                }
            }
        }

        return $seeded;
    }

    /**
     * Update seeding for a bracket with new order.
     */
    public function updateSeeding(Bracket $bracket, array $newOrder): void
    {
        DB::transaction(function () use ($bracket, $newOrder) {
            // Delete existing seeds
            $bracket->seeds()->delete();

            // Create new seeds with updated positions
            $seedsData = [];
            
            foreach ($newOrder as $index => $participant) {
                $seedsData[] = [
                    'bracket_id' => $bracket->id,
                    'participant_id' => $participant['participant_id'],
                    'participant_type' => $participant['participant_type'],
                    'participant_name' => $participant['participant_name'],
                    'seed_position' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            BracketSeed::insert($seedsData);
        });
    }

    /**
     * Get standard seed pairings for tournament bracket.
     * Returns array of matchups based on standard tournament seeding.
     */
    private function getStandardSeedPairings(int $totalSeeds): array
    {
        // Find next power of 2
        $bracketSize = (int) pow(2, ceil(log($totalSeeds, 2)));
        
        // Generate standard tournament pairings
        $pairings = $this->generatePairings($bracketSize);
        
        return $pairings;
    }

    /**
     * Generate standard tournament pairings recursively.
     */
    private function generatePairings(int $bracketSize): array
    {
        if ($bracketSize === 2) {
            return [[1, 2]];
        }

        // Get pairings for half the bracket size
        $halfPairings = $this->generatePairings($bracketSize / 2);
        
        $pairings = [];
        
        foreach ($halfPairings as $pairing) {
            // For each pairing, create two new pairings
            // First pairing: keep first seed, pair with complement
            $pairings[] = [$pairing[0], $bracketSize + 1 - $pairing[0]];
            
            // Second pairing: keep second seed, pair with complement
            $pairings[] = [$pairing[1], $bracketSize + 1 - $pairing[1]];
        }

        return $pairings;
    }
}
