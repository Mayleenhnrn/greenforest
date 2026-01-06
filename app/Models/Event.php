<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'description',
        'slug',
        'event_date',
        'venue',
        'venue_address',
        'registration_fields',
        'csv_template_path',
        'registration_start',
        'registration_end',
        'is_active',
        'allow_registration',
        'max_participants',
        'instructions',
        'registration_manually_closed',
        'registration_manually_opened',
        'manual_control_updated_at',
        'manual_control_updated_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'registration_start' => 'datetime',
            'registration_end' => 'datetime',
            'registration_fields' => 'array',
            'is_active' => 'boolean',
            'allow_registration' => 'boolean',
            'registration_manually_closed' => 'boolean',
            'registration_manually_opened' => 'boolean',
            'manual_control_updated_at' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->name) . '-' . Str::random(6);
            }
        });
    }

    /**
     * Get the client that owns the event.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the participants for the event.
     */
    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }



    /**
     * Get the checkins for the event.
     */
    public function checkins(): HasMany
    {
        return $this->hasMany(Checkin::class);
    }

    /**
     * Get the competitions for the event.
     */
    public function competitions(): HasMany
    {
        return $this->hasMany(Competition::class)->orderBy('display_order');
    }

    /**
     * Get participants from roster (uploaded by client)
     */
    public function rosterParticipants(): HasMany
    {
        return $this->hasMany(Participant::class)->where('is_from_roster', true);
    }

    /**
     * Get participants who registered publicly
     */
    public function registeredParticipants(): HasMany
    {
        return $this->hasMany(Participant::class)->where('is_from_roster', false);
    }

    /**
     * Get activated participants (with tickets)
     * Includes both 'matched_activated' and 'present' statuses
     */
    public function activatedParticipants(): HasMany
    {
        return $this->hasMany(Participant::class)->whereIn('status', ['matched_activated', 'present']);
    }

    /**
     * Check if registration is currently open
     */
    public function isRegistrationOpen(): bool
    {
        if (!$this->allow_registration || !$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->registration_start && $now->lt($this->registration_start)) {
            return false;
        }

        if ($this->registration_end && $now->gt($this->registration_end)) {
            return false;
        }

        return true;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the user who last updated manual control
     */
    public function manualControlUpdatedBy()
    {
        return $this->belongsTo(User::class, 'manual_control_updated_by');
    }

    /**
     * Check if registration is currently open considering manual controls
     */
    public function isRegistrationOpenWithManualControl()
    {
        // If manually closed, registration is closed regardless of dates
        if ($this->registration_manually_closed) {
            return false;
        }

        // If manually opened, registration is open regardless of dates and allow_registration flag
        // This allows superadmin to override the allow_registration setting
        if ($this->registration_manually_opened) {
            return $this->is_active; // Only check if event is active, ignore allow_registration
        }

        // Default behavior: use existing method
        return $this->isRegistrationOpen();
    }

    /**
     * Get registration status text
     */
    public function getRegistrationStatusText()
    {
        if ($this->registration_manually_closed) {
            return 'Manually Closed';
        }

        if ($this->registration_manually_opened) {
            return 'Manually Opened';
        }

        $now = now();

        // Check if registration hasn't started yet (only if registration_start is set)
        if ($this->registration_start && $now->lessThan($this->registration_start)) {
            return 'Not Started';
        }

        // Check if registration has ended (only if registration_end is set)
        if ($this->registration_end && $now->greaterThan($this->registration_end)) {
            return 'Ended';
        }

        return 'Open';
    }

    /**
     * Enable registration for this event
     */
    public function enableRegistration()
    {
        $this->update(['allow_registration' => true]);
        return $this;
    }

    /**
     * Disable registration for this event
     */
    public function disableRegistration()
    {
        $this->update(['allow_registration' => false]);
        return $this;
    }

    /**
     * Get fixed registration fields for all events
     * This replaces the dynamic custom fields system
     */
    public static function getFixedRegistrationFields(): array
    {
        return [
            [
                'name' => 'name',
                'type' => 'text',
                'label' => 'Employee Name',
                'is_required' => true,
            ],
            [
                'name' => 'department',
                'type' => 'select',
                'label' => 'Department',
                'is_required' => true,
                'options' => Participant::getDepartmentList(),
            ],
            [
                'name' => 'description',
                'type' => 'select',
                'label' => 'Description',
                'is_required' => false,
                'options' => array_keys(Participant::getDescriptionOptions()),
            ],
            [
                'name' => 'gender',
                'type' => 'select',
                'label' => 'Gender',
                'is_required' => false,
                'options' => array_keys(Participant::getGenderOptions()),
            ],
            [
                'name' => 'group',
                'type' => 'text',
                'label' => 'Group',
                'is_required' => false,
            ],
            [
                'name' => 'sport_category',
                'type' => 'select',
                'label' => 'Sport Category',
                'is_required' => false,
                'options' => array_keys(Participant::getSportCategoryOptions()),
            ],
        ];
    }

    /**
     * Get participants by department
     */
    public function getParticipantsByDepartment()
    {
        return $this->participants()
            ->select('department', DB::raw('count(*) as total'))
            ->whereNotNull('department')
            ->groupBy('department')
            ->get();
    }

    /**
     * Get present participants count by department
     */
    public function getPresentParticipantsByDepartment()
    {
        return $this->participants()
            ->select('department', DB::raw('count(*) as total'))
            ->where('status', 'present')
            ->whereNotNull('department')
            ->groupBy('department')
            ->get();
    }
}
