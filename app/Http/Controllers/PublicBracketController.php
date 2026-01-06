<?php

namespace App\Http\Controllers;

use App\Models\Bracket;
use App\Models\Event;
use App\Services\BracketService;
use Illuminate\Http\Request;

class PublicBracketController extends Controller
{
    protected $bracketService;

    public function __construct(BracketService $bracketService)
    {
        $this->bracketService = $bracketService;
    }

    /**
     * Display the public bracket view.
     */
    public function show(string $eventSlug, int $competitionId, int $bracketId)
    {
        // Find the event by slug
        $event = Event::where('slug', $eventSlug)->firstOrFail();

        // Find the bracket
        $bracket = Bracket::with(['competition', 'matches'])
            ->where('id', $bracketId)
            ->where('competition_id', $competitionId)
            ->firstOrFail();

        // Check if bracket is published
        if (!$bracket->is_published) {
            abort(404, 'Bracket not found or not published.');
        }

        // Verify the bracket belongs to the event
        if ($bracket->competition->event_id !== $event->id) {
            abort(404, 'Bracket not found.');
        }

        // Get bracket structure
        $bracketStructure = $this->bracketService->getBracketStructure($bracket);

        // Check if bracket is complete
        $isComplete = $bracket->isComplete();

        // Get winner if complete
        $winner = $bracket->getWinner();

        $competition = $bracket->competition;

        return view('public.bracket', compact(
            'event',
            'competition',
            'bracket',
            'bracketStructure',
            'isComplete',
            'winner'
        ));
    }
}
