<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BracketMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'bracket_id',
        'round_number',
        'match_number',
        'position',
        'participant1_id',
        'participant1_type',
        'participant1_name',
        'participant2_id',
        'participant2_type',
        'participant2_name',
        'winner_id',
        'winner_type',
        'score1',
        'score2',
        'is_bye',
        'next_match_id',
        'status',
        'played_at',
    ];

    protected function casts(): array
    {
        return [
            'round_number' => 'integer',
            'match_number' => 'integer',
            'position' => 'integer',
            'participant1_id' => 'integer',
            'participant2_id' => 'integer',
            'winner_id' => 'integer',
            'next_match_id' => 'integer',
            'is_bye' => 'boolean',
            'played_at' => 'datetime',
        ];
    }

    /**
     * Get the bracket that owns the match.
     */
    public function bracket(): BelongsTo
    {
        return $this->belongsTo(Bracket::class);
    }

    /**
     * Get the next match in the bracket.
     */
    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(BracketMatch::class, 'next_match_id');
    }

    /**
     * Set the winner of the match.
     */
    public function setWinner(int $winnerId, string $winnerType): void
    {
        $this->update([
            'winner_id' => $winnerId,
            'winner_type' => $winnerType,
            'status' => 'completed',
            'played_at' => now(),
        ]);
    }

    /**
     * Get the display name for participant 1.
     */
    public function getParticipant1DisplayName(): string
    {
        return $this->participant1_name ?? 'TBD';
    }

    /**
     * Get the display name for participant 2.
     */
    public function getParticipant2DisplayName(): string
    {
        return $this->participant2_name ?? 'TBD';
    }

    /**
     * Get the status attribute with proper enum handling.
     */
    public function getStatusAttribute($value): string
    {
        return $value;
    }
}
