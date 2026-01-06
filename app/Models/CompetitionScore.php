<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'participant_id',
        'team_group',
        'score',
        'rank',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'rank' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Get the competition that owns the score.
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Get the participant that owns the score.
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    /**
     * Get the display name (participant name or team name)
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->participant_id) {
            return $this->participant->name;
        }
        return $this->team_group ?? 'Unknown';
    }

    /**
     * Get formatted score
     */
    public function getFormattedScoreAttribute(): string
    {
        return $this->competition->formatScore($this->score);
    }

    /**
     * Get time in minutes from metadata
     */
    public function getTimeMinutesAttribute(): ?float
    {
        // Use the casted metadata property
        $metadata = $this->metadata;
        
        if (!$metadata || !is_array($metadata)) {
            return null;
        }
        
        return isset($metadata['time_minutes']) ? floatval($metadata['time_minutes']) : null;
    }

    /**
     * Get formatted time display
     */
    public function getFormattedTimeAttribute(): ?string
    {
        $time = $this->time_minutes;
        if ($time === null) {
            return null;
        }
        
        // Format: show decimals only if needed (20 instead of 20.00)
        $formatted = $time == floor($time) ? number_format($time, 0) : number_format($time, 2);
        return $formatted . ' min';
    }
}

