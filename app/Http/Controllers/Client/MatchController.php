<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bracket;
use App\Models\BracketMatch;
use App\Models\Competition;
use App\Models\Event;
use App\Services\BracketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatchController extends Controller
{
    protected BracketService $bracketService;

    public function __construct(BracketService $bracketService)
    {
        $this->bracketService = $bracketService;
    }

    /**
     * Update match result and advance winner.
     */
    public function updateResult(Request $request, Event $event, Competition $competition, Bracket $bracket, BracketMatch $match)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id ||
            $match->bracket_id !== $bracket->id) {
            abort(403);
        }

        $validated = $request->validate([
            'winner_id' => 'required|integer',
            'winner_type' => 'required|string|in:participant,team',
            'score1' => 'nullable|string|max:50',
            'score2' => 'nullable|string|max:50',
        ]);

        try {
            // Validate that winner is one of the participants
            if ($validated['winner_id'] !== $match->participant1_id && 
                $validated['winner_id'] !== $match->participant2_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Winner must be one of the match participants.',
                ], 422);
            }

            // Validate that both participants are present
            if (!$match->participant1_id || !$match->participant2_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Both participants must be present to determine a winner.',
                ], 422);
            }

            // Advance winner
            $this->bracketService->advanceWinner(
                $match,
                $validated['winner_id'],
                $validated['winner_type'],
                $validated['score1'] ?? null,
                $validated['score2'] ?? null
            );

            // Return JSON response for AJAX
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Match result recorded successfully.',
                    'match' => [
                        'id' => $match->id,
                        'winner_id' => $match->fresh()->winner_id,
                        'status' => $match->fresh()->status,
                    ],
                ]);
            }

            return redirect()->back()
                ->with('success', 'Match result recorded successfully.');

        } catch (\InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->back()
                ->with('error', $e->getMessage());

        } catch (\Exception $e) {
            \Log::error('Match result update failed', [
                'error' => $e->getMessage(),
                'match_id' => $match->id,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to record match result. Please try again.',
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to record match result. Please try again.');
        }
    }

    /**
     * Swap participants between matches.
     */
    public function swapParticipants(Request $request, Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        $validated = $request->validate([
            'match1_id' => 'required|integer|exists:matches,id',
            'match1_slot' => 'required|string|in:participant1,participant2',
            'match2_id' => 'required|integer|exists:matches,id',
            'match2_slot' => 'required|string|in:participant1,participant2',
        ]);

        try {
            DB::beginTransaction();

            // Get both matches
            $match1 = BracketMatch::findOrFail($validated['match1_id']);
            $match2 = BracketMatch::findOrFail($validated['match2_id']);

            // Validate matches belong to this bracket
            if ($match1->bracket_id !== $bracket->id || $match2->bracket_id !== $bracket->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid match selection.',
                ], 422);
            }

            // Prevent swapping in completed matches
            if ($match1->status === 'completed' || $match2->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot swap participants in completed matches.',
                ], 422);
            }

            // Get participant data from match1
            $slot1 = $validated['match1_slot'];
            $participant1_id = $match1->{$slot1 . '_id'};
            $participant1_type = $match1->{$slot1 . '_type'};
            $participant1_name = $match1->{$slot1 . '_name'};

            // Get participant data from match2
            $slot2 = $validated['match2_slot'];
            $participant2_id = $match2->{$slot2 . '_id'};
            $participant2_type = $match2->{$slot2 . '_type'};
            $participant2_name = $match2->{$slot2 . '_name'};

            // Swap participants
            $match1->update([
                $slot1 . '_id' => $participant2_id,
                $slot1 . '_type' => $participant2_type,
                $slot1 . '_name' => $participant2_name,
            ]);

            $match2->update([
                $slot2 . '_id' => $participant1_id,
                $slot2 . '_type' => $participant1_type,
                $slot2 . '_name' => $participant1_name,
            ]);

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Participants swapped successfully.',
                ]);
            }

            return redirect()->back()
                ->with('success', 'Participants swapped successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Participant swap failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to swap participants. Please try again.',
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to swap participants. Please try again.');
        }
    }
}
