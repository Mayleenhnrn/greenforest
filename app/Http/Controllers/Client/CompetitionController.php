<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Competition;
use App\Models\CompetitionScore;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompetitionController extends Controller
{
    /**
     * Display a listing of competitions for an event
     */
    public function index(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $competitions = $event->competitions()->withCount('scores')->get();

        return view('client.competitions.index', compact('event', 'competitions'));
    }

    /**
     * Show the form for creating a new competition
     */
    public function create(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        return view('client.competitions.create', compact('event'));
    }

    /**
     * Store a newly created competition
     */
    public function store(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scoring_type' => 'required|in:points,ranking,time,custom',
            'competition_level' => 'required|in:individual,team',
            'max_score' => 'nullable|integer|min:1',
            'time_unit' => 'nullable|in:seconds,minutes,hours',
            'lower_is_better' => 'boolean',
            'is_public' => 'boolean',
        ]);

        try {
            $validated['event_id'] = $event->id;
            $validated['display_order'] = $event->competitions()->max('display_order') + 1;
            $validated['lower_is_better'] = $request->boolean('lower_is_better');
            $validated['is_public'] = $request->boolean('is_public');

            $competition = Competition::create($validated);

            return redirect()->route('client.competitions.show', [$event, $competition])
                ->with('success', 'Competition created successfully.');

        } catch (\Exception $e) {
            \Log::error('Competition creation failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create competition. Please try again.');
        }
    }

    /**
     * Display the specified competition
     */
    public function show(Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        $competition->load(['scores.participant', 'bracket']);

        // Get participants or groups for scoring
        if ($competition->competition_level === 'individual') {
            $participants = $event->participants()
                ->whereIn('status', ['matched_activated', 'registered', 'present'])
                ->orderBy('name')
                ->get();
            
            $groups = null;
        } else {
            $participants = null;
            $groups = $event->participants()
                ->whereIn('status', ['matched_activated', 'registered', 'present'])
                ->whereNotNull('group')
                ->pluck('group')
                ->unique()
                ->sort()
                ->values();
        }

        $leaderboard = $competition->leaderboard()->get();
        $bracket = $competition->bracket;

        return view('client.competitions.show', compact('event', 'competition', 'participants', 'groups', 'leaderboard', 'bracket'));
    }

    /**
     * Show the form for editing the competition
     */
    public function edit(Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        return view('client.competitions.edit', compact('event', 'competition'));
    }

    /**
     * Update the specified competition
     */
    public function update(Request $request, Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scoring_type' => 'required|in:points,ranking,time,custom',
            'competition_level' => 'required|in:individual,team',
            'max_score' => 'nullable|integer|min:1',
            'time_unit' => 'nullable|in:seconds,minutes,hours',
            'lower_is_better' => 'boolean',
            'is_public' => 'boolean',
        ]);

        try {
            $validated['lower_is_better'] = $request->boolean('lower_is_better');
            $validated['is_public'] = $request->boolean('is_public');

            $competition->update($validated);

            return redirect()->route('client.competitions.show', [$event, $competition])
                ->with('success', 'Competition updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Competition update failed', [
                'error' => $e->getMessage(),
                'competition_id' => $competition->id,
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update competition. Please try again.');
        }
    }

    /**
     * Remove the specified competition
     */
    public function destroy(Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        try {
            $competition->delete();

            return redirect()->route('client.competitions.index', $event)
                ->with('success', 'Competition deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Competition deletion failed', [
                'error' => $e->getMessage(),
                'competition_id' => $competition->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete competition. Please try again.');
        }
    }

    /**
     * Toggle competition published status
     */
    public function togglePublish(Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        try {
            $competition->update(['is_published' => !$competition->is_published]);

            $status = $competition->is_published ? 'published' : 'unpublished';

            return redirect()->back()
                ->with('success', "Competition {$status} successfully.");

        } catch (\Exception $e) {
            \Log::error('Competition publish toggle failed', [
                'error' => $e->getMessage(),
                'competition_id' => $competition->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update competition status. Please try again.');
        }
    }

    /**
     * Add or update a score
     */
    public function addScore(Request $request, Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        $rules = [
            'score' => 'required|numeric|min:0',
            'time_minutes' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ];

        if ($competition->competition_level === 'individual') {
            $rules['participant_id'] = 'required|exists:participants,id';
        } else {
            $rules['team_group'] = 'required|string';
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            // Prepare metadata with time if provided
            $metadata = [];
            if (!empty($validated['time_minutes'])) {
                $metadata['time_minutes'] = floatval($validated['time_minutes']);
            }

            $scoreData = [
                'competition_id' => $competition->id,
                'score' => $validated['score'],
                'notes' => $validated['notes'] ?? null,
                'metadata' => !empty($metadata) ? $metadata : null, // Laravel will handle JSON encoding
            ];

            if ($competition->competition_level === 'individual') {
                $scoreData['participant_id'] = $validated['participant_id'];
                $scoreData['team_group'] = null;
                
                CompetitionScore::updateOrCreate(
                    [
                        'competition_id' => $competition->id,
                        'participant_id' => $validated['participant_id'],
                    ],
                    $scoreData
                );
            } else {
                $scoreData['team_group'] = $validated['team_group'];
                $scoreData['participant_id'] = null;
                
                CompetitionScore::updateOrCreate(
                    [
                        'competition_id' => $competition->id,
                        'team_group' => $validated['team_group'],
                    ],
                    $scoreData
                );
            }

            // Recalculate ranks
            $competition->calculateRanks();

            DB::commit();

            return redirect()->back()
                ->with('success', 'Score added successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Score addition failed', [
                'error' => $e->getMessage(),
                'competition_id' => $competition->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to add score. Please try again.');
        }
    }

    /**
     * Update a score
     */
    public function updateScore(Request $request, Event $event, Competition $competition, CompetitionScore $score)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $score->competition_id !== $competition->id) {
            abort(403);
        }

        $validated = $request->validate([
            'score' => 'nullable|numeric|min:0',
            'time_minutes' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $updateData = [];

            // Update score if provided (check if key exists in request)
            if (array_key_exists('score', $request->all())) {
                $updateData['score'] = $validated['score'];
            }

            // Update notes if provided
            if (array_key_exists('notes', $request->all())) {
                $updateData['notes'] = $validated['notes'];
            }

            // Update time in metadata if provided
            if (array_key_exists('time_minutes', $request->all())) {
                $metadata = $score->metadata ?? [];
                $timeValue = $validated['time_minutes'];
                
                if ($timeValue !== null && $timeValue !== '') {
                    $metadata['time_minutes'] = floatval($timeValue);
                } else {
                    unset($metadata['time_minutes']);
                }
                // Don't json_encode - Laravel will handle it with cast
                $updateData['metadata'] = !empty($metadata) ? $metadata : null;
            }

            if (!empty($updateData)) {
                $score->update($updateData);
            }

            // Recalculate ranks
            $competition->calculateRanks();

            DB::commit();

            return redirect()->back()
                ->with('success', 'Score updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Score update failed', [
                'error' => $e->getMessage(),
                'score_id' => $score->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update score. Please try again.');
        }
    }

    /**
     * Delete a score
     */
    public function deleteScore(Event $event, Competition $competition, CompetitionScore $score)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $score->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            $score->delete();

            // Recalculate ranks
            $competition->calculateRanks();

            DB::commit();

            return redirect()->back()
                ->with('success', 'Score deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Score deletion failed', [
                'error' => $e->getMessage(),
                'score_id' => $score->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete score. Please try again.');
        }
    }
}

