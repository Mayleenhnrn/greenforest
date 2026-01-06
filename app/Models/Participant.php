<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'team_name',
        'department', // Changed from 'division' to 'department'
        'description', // New field
        'gender', // New field
        'group', // New field
        'sport_category', // New field for sport selection
        'registration_data',
        'roster_data',
        'status',
        'ticket_token',
        'qr_code_path',
        'ticket_sent_at',
        'registered_at',
        'match_score',
        'match_notes',
        'is_from_roster',
        'registered_by_admin',
        'registered_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'registration_data' => 'array',
            'roster_data' => 'array',
            'ticket_sent_at' => 'datetime',
            'registered_at' => 'datetime',
            'is_from_roster' => 'boolean',
            'registered_by_admin' => 'boolean',
            'match_score' => 'float',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($participant) {
            if (empty($participant->ticket_token)) {
                $participant->ticket_token = Str::random(32);
            }
            if (empty($participant->registered_at)) {
                $participant->registered_at = now();
            }
        });
    }

    /**
     * Get the event that owns the participant.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the checkin for the participant.
     */
    public function checkin(): HasOne
    {
        return $this->hasOne(Checkin::class);
    }

    /**
     * Check if participant is checked in
     */
    public function isCheckedIn(): bool
    {
        return $this->checkin()->exists();
    }

    /**
     * Check if participant is marked as present (new attendance system)
     */
    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    /**
     * Mark participant as present
     */
    public function markAsPresent(): void
    {
        $this->update(['status' => 'present']);
    }

    /**
     * Check if participant has active ticket
     */
    public function hasActiveTicket(): bool
    {
        return $this->status === 'matched_activated' && !empty($this->ticket_token);
    }

    /**
     * Get department list (fixed 16 departments)
     */
    public static function getDepartmentList(): array
    {
        return [
            'FRS',
            'FIN',
            'OPS',
            'MKT',
            'WHS',
            'ECOM',
            'HR',
            'IT',
            'OBF',
            'GM',
            'OFO',
            'PP',
            'PFO',
            'Government',
            'Wholesale',
            'CS',
        ];
    }

    /**
     * Get gender options
     */
    public static function getGenderOptions(): array
    {
        return [
            'Male' => 'Male',
            'Female' => 'Female',
        ];
    }

    /**
     * Get sport category options
     */
    public static function getSportCategoryOptions(): array
    {
        return [
            'Tenis Meja' => 'Tenis Meja',
            'Badminton' => 'Badminton',
            'Running' => 'Running',
            'No Activity' => 'No Activity',
        ];
    }

    /**
     * Get description options for registration
     */
    public static function getDescriptionOptions(): array
    {
        return [
            'Internal' => 'Internal',
            'External' => 'External',
            'HOD' => 'HOD',
        ];
    }

    /**
     * Normalize gender value from various formats to standard format
     */
    public static function normalizeGender(?string $gender): ?string
    {
        if (empty($gender)) {
            return null;
        }

        $gender = trim(strtolower($gender));

        // Map various gender formats to standard values
        $genderMap = [
            'm' => 'Male',
            'male' => 'Male',
            'laki-laki' => 'Male',
            'l' => 'Male',
            'f' => 'Female',
            'female' => 'Female',
            'perempuan' => 'Female',
            'p' => 'Female',
        ];

        return $genderMap[$gender] ?? null;
    }

    /**
     * Get ticket URL
     */
    public function getTicketUrl(): string
    {
        return route('ticket.show', ['token' => $this->ticket_token]);
    }

    /**
     * Scope for pending participants
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for activated participants
     */
    public function scopeActivated($query)
    {
        return $query->where('status', 'matched_activated');
    }

    /**
     * Scope for duplicate participants
     */
    public function scopeDuplicate($query)
    {
        return $query->where('status', 'duplicate');
    }

    /**
     * Scope for roster participants
     */
    public function scopeFromRoster($query)
    {
        return $query->where('is_from_roster', true);
    }

    /**
     * Scope for registered participants
     */
    public function scopeRegistered($query)
    {
        return $query->where('is_from_roster', false);
    }
}
