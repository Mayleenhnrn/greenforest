<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'description',
        'scoring_type',
        'competition_level',
        'max_score',
        'time_unit',
        'lower_is_better',
        'display_order',
        'is_published',
        'is_public',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'max_score' => 'integer',
            'display_order' => 'integer',
            'is_published' => 'boolean',
            'is_public' => 'boolean',
            'lower_is_better' => 'boolean',
            'settings' => 'array',
        ];
    }

    /**
     * Get the event that owns the competition.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the scores for the competition.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(CompetitionScore::class);
    }

    /**
     * Get the bracket for the competition.
     */
    public function bracket()
    {
        return $this->hasOne(Bracket::class);
    }

    /**
     * Get the leaderboard (scores ordered by rank)
     */
    public function leaderboard()
    {
        return $this->scores()
            ->orderBy('rank', 'asc');
    }

    /**
     * Calculate and update ranks for all scores
     * Sorts by score first, then by time (if available) as tiebreaker
     */
    public function calculateRanks(): void
    {
        $scores = $this->scores()->get();

        // Sort scores: primary by score, secondary by time (faster wins)
        $sorted = $scores->sortBy(function ($score) {
            $metadata = $score->metadata;
            
            // Decode if string
            if (is_string($metadata)) {
                $metadata = json_decode($metadata, true);
            }
            
            // Get time or use high number if no time
            $timeMinutes = (is_array($metadata) && isset($metadata['time_minutes'])) 
                ? floatval($metadata['time_minutes']) 
                : 999999;
            
            // Create sort key: score (inverted if higher is better), then time
            if ($this->lower_is_better) {
                return [$score->score, $timeMinutes];
            } else {
                return [-$score->score, $timeMinutes]; // Negative for DESC order
            }
        })->values();

        $rank = 1;
        foreach ($sorted as $score) {
            $score->update(['rank' => $rank]);
            $rank++;
        }
    }

    /**
     * Get scoring type options
     */
    public static function getScoringTypes(): array
    {
        return [
            'points' => 'Points-based',
            'ranking' => 'Ranking-based',
            'time' => 'Time-based',
            'custom' => 'Custom',
        ];
    }

    /**
     * Get competition level options
     */
    public static function getCompetitionLevels(): array
    {
        return [
            'individual' => 'Individual Participants',
            'team' => 'Team/Group',
        ];
    }

    /**
     * Get time unit options
     */
    public static function getTimeUnits(): array
    {
        return [
            'seconds' => 'Seconds',
            'minutes' => 'Minutes',
            'hours' => 'Hours',
        ];
    }

    /**
     * Format score for display
     */
    public function formatScore($score): string
    {
        if ($this->scoring_type === 'time') {
            return $this->formatTimeScore($score);
        }

        if ($this->scoring_type === 'ranking') {
            return $this->formatRankingScore($score);
        }

        return number_format($score, 2);
    }

    /**
     * Format time score
     */
    private function formatTimeScore($seconds): string
    {
        if ($this->time_unit === 'hours') {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $secs = $seconds % 60;
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        }

        if ($this->time_unit === 'minutes') {
            $minutes = floor($seconds / 60);
            $secs = $seconds % 60;
            return sprintf('%02d:%02d', $minutes, $secs);
        }

        return number_format($seconds, 2) . 's';
    }

    /**
     * Format ranking score
     */
    private function formatRankingScore($rank): string
    {
        $suffix = 'th';
        if ($rank % 100 < 11 || $rank % 100 > 13) {
            switch ($rank % 10) {
                case 1: $suffix = 'st'; break;
                case 2: $suffix = 'nd'; break;
                case 3: $suffix = 'rd'; break;
            }
        }
        return $rank . $suffix;
    }

    /**
     * Get public leaderboard URL
     */
    public function getPublicUrl(): string
    {
        return route('leaderboard.show', [
            'event' => $this->event->slug,
            'competition' => $this->id
        ]);
    }
}

