<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Competition;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    /**
     * Display event leaderboard (all competitions)
     */
    public function index(Event $event)
    {
        $competitions = $event->competitions()
            ->where('is_published', true)
            ->where('is_public', true)
            ->withCount('scores')
            ->get();

        if ($competitions->isEmpty()) {
            abort(404, 'No public leaderboards available for this event.');
        }

        return view('leaderboard.index', compact('event', 'competitions'));
    }

    /**
     * Display specific competition leaderboard
     */
    public function show(Event $event, Competition $competition)
    {
        // Verify competition belongs to event and is public
        if ($competition->event_id !== $event->id) {
            abort(404);
        }

        if (!$competition->is_published || !$competition->is_public) {
            abort(403, 'This leaderboard is not publicly available.');
        }

        $leaderboard = $competition->leaderboard()->get();

        return view('leaderboard.show', compact('event', 'competition', 'leaderboard'));
    }
}

