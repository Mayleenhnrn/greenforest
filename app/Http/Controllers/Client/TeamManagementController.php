<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamManagementController extends Controller
{
    /**
     * Show team management page
     */
    public function index(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Only get participants from roster (not yet activated)
        $participants = $event->participants()
            ->where('is_from_roster', true)
            ->where('status', 'pending')
            ->orderBy('group')
            ->orderBy('name')
            ->get();

        // Get unique groups
        $groups = $participants->pluck('group')->filter()->unique()->sort()->values();

        // Group participants by group
        $groupedParticipants = $participants->groupBy('group');

        $stats = [
            'total_participants' => $participants->count(),
            'assigned_participants' => $participants->whereNotNull('group')->count(),
            'unassigned_participants' => $participants->whereNull('group')->count(),
            'total_groups' => $groups->count(),
        ];

        return view('client.teams.index', compact('event', 'participants', 'groups', 'groupedParticipants', 'stats'));
    }

    /**
     * Auto-distribute participants into groups
     */
    public function autoDistribute(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'num_groups' => 'required|integer|min:2|max:50',
            'group_prefix' => 'required|string|max:50',
            'include_assigned' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Get participants to distribute (only from roster, not yet activated)
            $query = $event->participants()
                ->where('is_from_roster', true)
                ->where('status', 'pending');

            if (!$request->boolean('include_assigned')) {
                $query->whereNull('group');
            }

            $participants = $query->get()->shuffle(); // Randomize

            if ($participants->isEmpty()) {
                DB::rollBack();
                return redirect()->back()->with('error', 'No participants available for distribution.');
            }

            $numGroups = $validated['num_groups'];
            $groupPrefix = $validated['group_prefix'];

            // Distribute participants evenly
            $participantsPerGroup = ceil($participants->count() / $numGroups);
            $currentGroup = 1;
            $currentCount = 0;

            foreach ($participants as $participant) {
                $groupName = $groupPrefix . ' ' . $currentGroup;
                $participant->update(['group' => $groupName]);

                $currentCount++;
                if ($currentCount >= $participantsPerGroup && $currentGroup < $numGroups) {
                    $currentGroup++;
                    $currentCount = 0;
                }
            }

            DB::commit();

            return redirect()->route('client.teams.index', $event)
                ->with('success', "Successfully distributed {$participants->count()} participants into {$numGroups} groups.");

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Team auto-distribution failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return redirect()->back()->with('error', 'Failed to distribute participants. Please try again.');
        }
    }

    /**
     * Manually assign participants to a group
     */
    public function assignToGroup(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'participant_ids' => 'required|array',
            'participant_ids.*' => 'exists:participants,id',
            'group_name' => 'required|string|max:100',
        ]);

        try {
            DB::beginTransaction();

            // Only update roster participants (not yet activated)
            $updated = Participant::whereIn('id', $validated['participant_ids'])
                ->where('event_id', $event->id)
                ->where('is_from_roster', true)
                ->where('status', 'pending')
                ->update(['group' => $validated['group_name']]);

            DB::commit();

            return redirect()->route('client.teams.index', $event)
                ->with('success', "Successfully assigned {$updated} participant(s) to {$validated['group_name']}.");

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Manual team assignment failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return redirect()->back()->with('error', 'Failed to assign participants. Please try again.');
        }
    }

    /**
     * Remove participants from groups
     */
    public function removeFromGroup(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'participant_ids' => 'required|array',
            'participant_ids.*' => 'exists:participants,id',
        ]);

        try {
            DB::beginTransaction();

            // Only update roster participants (not yet activated)
            $updated = Participant::whereIn('id', $validated['participant_ids'])
                ->where('event_id', $event->id)
                ->where('is_from_roster', true)
                ->where('status', 'pending')
                ->update(['group' => null]);

            DB::commit();

            return redirect()->route('client.teams.index', $event)
                ->with('success', "Successfully removed {$updated} participant(s) from their groups.");

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Remove from group failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return redirect()->back()->with('error', 'Failed to remove participants. Please try again.');
        }
    }

    /**
     * Clear all group assignments
     */
    public function clearAll(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            // Only clear roster participants (not yet activated)
            $updated = $event->participants()
                ->where('is_from_roster', true)
                ->where('status', 'pending')
                ->update(['group' => null]);

            DB::commit();

            return redirect()->route('client.teams.index', $event)
                ->with('success', "Successfully cleared all group assignments ({$updated} participants).");

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Clear all groups failed', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return redirect()->back()->with('error', 'Failed to clear groups. Please try again.');
        }
    }
}

