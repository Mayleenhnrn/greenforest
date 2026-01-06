<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class BracketSeed extends Model
{
    use HasFactory;

    protected $fillable = [
        'bracket_id',
        'participant_id',
        'participant_type',
        'participant_name',
        'seed_position',
    ];

    protected function casts(): array
    {
        return [
            'bracket_id' => 'integer',
            'participant_id' => 'integer',
            'seed_position' => 'integer',
        ];
    }

    /**
     * Get the bracket that owns the seed.
     */
    public function bracket(): BelongsTo
    {
        return $this->belongsTo(Bracket::class);
    }

    /**
     * Scope to order seeds by position.
     */
    public function scopeOrderedByPosition(Builder $query): Builder
    {
        return $query->orderBy('seed_position');
    }
}
