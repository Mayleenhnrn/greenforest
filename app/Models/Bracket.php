<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bracket extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'total_participants',
        'total_rounds',
        'is_published',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'total_participants' => 'integer',
            'total_rounds' => 'integer',
            'is_published' => 'boolean',
            'settings' => 'array',
        ];
    }

    /**
     * Get the competition that owns the bracket.
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Get the matches for the bracket.
     */
    public function matches(): HasMany
    {
        return $this->hasMany(BracketMatch::class);
    }

    /**
     * Get the seeds for the bracket.
     */
    public function seeds(): HasMany
    {
        return $this->hasMany(BracketSeed::class);
    }

    /**
     * Get the public URL for the bracket.
     */
    public function getPublicUrl(): string
    {
        return route('public.bracket.show', [
            'eventSlug' => $this->competition->event->slug,
            'competitionId' => $this->competition_id,
            'bracketId' => $this->id,
        ]);
    }

    /**
     * Calculate the total number of rounds needed for a given participant count.
     */
    public function calculateTotalRounds(int $participantCount): int
    {
        if ($participantCount < 2) {
            return 0;
        }

        return (int) ceil(log($participantCount, 2));
    }

    /**
     * Check if the bracket is complete (all matches have winners).
     */
    public function isComplete(): bool
    {
        $totalMatches = $this->matches()->count();
        
        if ($totalMatches === 0) {
            return false;
        }

        $completedMatches = $this->matches()
            ->where('status', 'completed')
            ->count();

        return $totalMatches === $completedMatches;
    }

    /**
     * Get the tournament winner (winner of the final match).
     */
    public function getWinner(): ?array
    {
        if (!$this->isComplete()) {
            return null;
        }

        $finalMatch = $this->matches()
            ->where('round_number', $this->total_rounds)
            ->where('status', 'completed')
            ->first();

        if (!$finalMatch || !$finalMatch->winner_id) {
            return null;
        }

        return [
            'id' => $finalMatch->winner_id,
            'type' => $finalMatch->winner_type,
            'name' => $finalMatch->winner_id === $finalMatch->participant1_id 
                ? $finalMatch->participant1_name 
                : $finalMatch->participant2_name,
        ];
    }

    /**
     * Get the round name based on round number.
     */
    public function getRoundName(int $roundNumber): string
    {
        $roundsFromEnd = $this->total_rounds - $roundNumber;

        return match ($roundsFromEnd) {
            0 => 'Final',
            1 => 'Semi Final',
            2 => 'Quarter Final',
            default => 'Round of ' . (int) pow(2, $roundsFromEnd + 1),
        };
    }
}
