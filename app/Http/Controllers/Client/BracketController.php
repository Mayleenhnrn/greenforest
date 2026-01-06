<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bracket;
use App\Models\Competition;
use App\Models\Event;
use App\Services\BracketService;
use App\Services\BracketExportService;
use App\Services\SeedingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BracketController extends Controller
{
    protected BracketService $bracketService;
    protected SeedingService $seedingService;
    protected BracketExportService $exportService;

    public function __construct(
        BracketService $bracketService, 
        SeedingService $seedingService,
        BracketExportService $exportService
    ) {
        $this->bracketService = $bracketService;
        $this->seedingService = $seedingService;
        $this->exportService = $exportService;
    }

    /**
     * Show the form for creating a new bracket.
     */
    public function create(Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        // Check if bracket already exists
        if ($competition->bracket) {
            return redirect()->route('client.brackets.show', [$event, $competition, $competition->bracket])
                ->with('info', 'A bracket already exists for this competition.');
        }

        // Get participant count
        $participantCount = $competition->scores()->count();

        return view('client.brackets.create', compact('event', 'competition', 'participantCount'));
    }

    /**
     * Store a newly created bracket.
     */
    public function store(Request $request, Event $event, Competition $competition)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || $competition->event_id !== $event->id) {
            abort(403);
        }

        // Check if bracket already exists
        if ($competition->bracket) {
            return redirect()->route('client.brackets.show', [$event, $competition, $competition->bracket])
                ->with('info', 'A bracket already exists for this competition.');
        }

        try {
            DB::beginTransaction();

            // Create the bracket
            $bracket = $this->bracketService->createBracket($competition);

            // Get default seeding
            $seeds = $this->seedingService->getDefaultSeeding($competition);

            // Apply standard tournament seeding
            $seededParticipants = $this->seedingService->applyStandardSeeding($seeds);

            // Save seeds to database
            $this->seedingService->updateSeeding($bracket, $seededParticipants);

            // Generate matches
            $this->bracketService->generateMatches($bracket, $seededParticipants);

            DB::commit();

            return redirect()->route('client.brackets.show', [$event, $competition, $bracket])
                ->with('success', 'Bracket created successfully.');

        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', $e->getMessage());

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bracket creation failed', [
                'error' => $e->getMessage(),
                'competition_id' => $competition->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to create bracket. Please try again.');
        }
    }

    /**
     * Display the specified bracket.
     */
    public function show(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        // Get bracket structure
        $bracketStructure = $this->bracketService->getBracketStructure($bracket);

        // Check if bracket is complete
        $isComplete = $bracket->isComplete();

        // Get winner if complete
        $winner = $bracket->getWinner();

        return view('client.brackets.show', compact(
            'event',
            'competition',
            'bracket',
            'bracketStructure',
            'isComplete',
            'winner'
        ));
    }

    /**
     * Remove the specified bracket.
     */
    public function destroy(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            $bracket->delete();

            return redirect()->route('client.competitions.show', [$event, $competition])
                ->with('success', 'Bracket deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Bracket deletion failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete bracket. Please try again.');
        }
    }

    /**
     * Toggle bracket publish status.
     */
    public function togglePublish(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            // Validate that bracket has matches before publishing
            if (!$bracket->is_published && $bracket->matches()->count() === 0) {
                return redirect()->back()
                    ->with('error', 'Cannot publish bracket without matches. Please generate the bracket first.');
            }

            // Toggle publish status
            $bracket->update(['is_published' => !$bracket->is_published]);

            $status = $bracket->is_published ? 'published' : 'unpublished';

            return redirect()->back()
                ->with('success', "Bracket {$status} successfully.");

        } catch (\Exception $e) {
            \Log::error('Bracket publish toggle failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update bracket status. Please try again.');
        }
    }

    /**
     * Show the seeding interface.
     */
    public function seeding(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        // Get current seeds
        $seeds = $bracket->seeds()
            ->orderBy('seed_position')
            ->get();

        // If no seeds exist, get default seeding
        if ($seeds->isEmpty()) {
            $defaultSeeds = $this->seedingService->getDefaultSeeding($competition);
            $seeds = collect($defaultSeeds);
        }

        return view('client.brackets.seeding', compact('event', 'competition', 'bracket', 'seeds'));
    }

    /**
     * Update the seeding and regenerate bracket.
     */
    public function updateSeeding(Request $request, Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        $validated = $request->validate([
            'seeds' => 'required|array',
            'seeds.*.participant_id' => 'required|integer',
            'seeds.*.participant_type' => 'required|string|in:participant,team',
            'seeds.*.participant_name' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Update seeding
            $this->seedingService->updateSeeding($bracket, $validated['seeds']);

            // Regenerate matches with new seeding
            $this->bracketService->generateMatches($bracket, $validated['seeds']);

            DB::commit();

            return redirect()->route('client.brackets.show', [$event, $competition, $bracket])
                ->with('success', 'Bracket seeding updated and regenerated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bracket seeding update failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update seeding. Please try again.');
        }
    }

    /**
     * Reset the bracket (clear all match results).
     */
    public function reset(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            // Reset the bracket
            $this->bracketService->resetBracket($bracket);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Bracket reset successfully. All match results have been cleared.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bracket reset failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reset bracket. Please try again.');
        }
    }

    /**
     * Regenerate the bracket with new seeding.
     */
    public function regenerate(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            DB::beginTransaction();

            // Get current seeds
            $seeds = $bracket->seeds()
                ->orderBy('seed_position')
                ->get()
                ->map(function ($seed) {
                    return [
                        'participant_id' => $seed->participant_id,
                        'participant_type' => $seed->participant_type,
                        'participant_name' => $seed->participant_name,
                    ];
                })
                ->toArray();

            // If no seeds exist, get default seeding
            if (empty($seeds)) {
                $seeds = $this->seedingService->getDefaultSeeding($competition);
                $seeds = $this->seedingService->applyStandardSeeding($seeds);
                $this->seedingService->updateSeeding($bracket, $seeds);
            }

            // Regenerate the bracket
            $this->bracketService->regenerateBracket($bracket, $seeds);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Bracket regenerated successfully with current seeding.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bracket regeneration failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to regenerate bracket. Please try again.');
        }
    }

    /**
     * Export bracket as PDF.
     */
    public function exportPdf(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            $pdf = $this->exportService->exportToPdf($bracket);
            
            $filename = sprintf(
                'bracket-%s-%s-%s.pdf',
                \Str::slug($event->name),
                \Str::slug($competition->name),
                now()->format('Y-m-d')
            );

            return $pdf->download($filename);

        } catch (\Exception $e) {
            \Log::error('Bracket PDF export failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to export bracket as PDF. Please try again.');
        }
    }

    /**
     * Export bracket as PNG (returns HTML for client-side conversion).
     */
    public function exportPng(Event $event, Competition $competition, Bracket $bracket)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id || 
            $competition->event_id !== $event->id || 
            $bracket->competition_id !== $competition->id) {
            abort(403);
        }

        try {
            $html = $this->exportService->exportToPng($bracket);
            
            return response()->json([
                'success' => true,
                'html' => $html,
            ]);

        } catch (\Exception $e) {
            \Log::error('Bracket PNG export failed', [
                'error' => $e->getMessage(),
                'bracket_id' => $bracket->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to export bracket as PNG. Please try again.',
            ], 500);
        }
    }
}
