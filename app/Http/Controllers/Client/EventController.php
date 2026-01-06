<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $client = auth()->user()->client;

        if (!$client) {
            return redirect()->route('dashboard')->with('error', 'Please complete your client profile first.');
        }

        $events = $client->events()
            ->withCount(['participants', 'activatedParticipants'])
            ->latest()
            ->paginate(10);

        return view('client.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $client = auth()->user()->client;

        if (!$client) {
            return redirect()->route('dashboard')->with('error', 'Please complete your client profile first.');
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'event_date' => 'required|date|after:now',
                'venue' => 'required|string|max:255',
                'venue_address' => 'nullable|string',
                'registration_start' => 'nullable|date|before:event_date',
                'registration_end' => 'nullable|date|before:event_date|after:registration_start',
                'max_participants' => 'nullable|integer|min:1',
                'instructions' => 'nullable|string',
            ]);

            // Use fixed registration fields for all events
            $registrationFields = Event::getFixedRegistrationFields();

            $eventData = [
                'client_id' => $client->id,
                'name' => $validated['name'],
                'description' => $validated['description'],
                'event_date' => $validated['event_date'],
                'venue' => $validated['venue'],
                'venue_address' => $validated['venue_address'],
                'registration_start' => $validated['registration_start'],
                'registration_end' => $validated['registration_end'],
                'max_participants' => $validated['max_participants'],
                'instructions' => $validated['instructions'],
                'registration_fields' => $registrationFields,
                'slug' => Str::slug($validated['name']) . '-' . Str::random(6),
                'is_active' => true,
                'allow_registration' => false, // Will be enabled after roster upload
            ];

            $event = Event::create($eventData);

            return redirect()->route('client.events.show', $event)
                ->with('success', 'Event created successfully. Please upload participant roster to enable registration.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Event creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create event. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $event->load(['participants' => function($query) {
            $query->withCount('checkin');
        }]);

        $stats = [
            'total_participants' => $event->participants()->count(),
            'roster_participants' => $event->rosterParticipants()->count(),
            'registered_participants' => $event->registeredParticipants()->count(),
            'pending_participants' => $event->participants()->where('status', 'pending')->count(),
            'activated_participants' => $event->activatedParticipants()->count(),
            'checked_in_participants' => $event->checkins()->count(),
        ];

        // Department statistics
        $departmentStats = $event->participants()
            ->selectRaw('department,
                COUNT(*) as total,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "matched_activated" THEN 1 ELSE 0 END) as activated,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN EXISTS(SELECT 1 FROM checkins WHERE checkins.participant_id = participants.id) THEN 1 ELSE 0 END) as checked_in')
            ->whereNotNull('department')
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->get();

        // Status breakdown for pie chart
        $statusBreakdown = $event->participants()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // Gender breakdown for pie chart
        $genderBreakdown = $event->participants()
            ->whereNotNull('gender')
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->get()
            ->pluck('count', 'gender')
            ->toArray();

        return view('client.events.show', compact('event', 'stats', 'departmentStats', 'statusBreakdown', 'genderBreakdown'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        return view('client.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'venue_address' => 'nullable|string',
            'registration_start' => 'nullable|date|before:event_date',
            'registration_end' => 'nullable|date|before:event_date|after:registration_start',
            'max_participants' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
            'registration_fields' => 'required|array|min:2',
            'registration_fields.*.name' => 'required|string|max:255',
            'registration_fields.*.type' => 'required|string|in:text,email,number,date',
            'is_active' => 'boolean',
            'allow_registration' => 'boolean',
        ]);

        $event->update($validated);

        return redirect()->route('client.events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $event->delete();

        return redirect()->route('client.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Show check-in history for an event
     */
    public function checkinHistory(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Get all check-ins for this event with participant information
        $checkins = $event->checkins()
            ->with(['participant', 'participant.event'])
            ->orderBy('checked_in_at', 'desc')
            ->paginate(20);

        // Get statistics
        $stats = [
            'total_checkins' => $event->checkins()->count(),
            'total_participants' => $event->activatedParticipants()->count(),
            'checkin_rate' => $event->activatedParticipants()->count() > 0
                ? round(($event->checkins()->count() / $event->activatedParticipants()->count()) * 100, 1)
                : 0,
        ];

        return view('client.events.checkin-history', compact('event', 'checkins', 'stats'));
    }
}
