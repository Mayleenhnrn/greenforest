<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checkin extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'event_id',
        'checked_in_at',
        'checked_in_by',
        'scanner_device',
        'ip_address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($checkin) {
            if (empty($checkin->checked_in_at)) {
                $checkin->checked_in_at = now();
            }
        });
    }

    /**
     * Get the participant that owns the checkin.
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    /**
     * Get the event that owns the checkin.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
