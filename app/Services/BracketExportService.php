<?php

namespace App\Services;

use App\Models\Bracket;
use Illuminate\Support\Facades\View;

class BracketExportService
{
    protected BracketService $bracketService;

    public function __construct(BracketService $bracketService)
    {
        $this->bracketService = $bracketService;
    }

    /**
     * Export bracket as PNG image.
     * Returns the HTML that will be converted to PNG on the client side.
     */
    public function exportToPng(Bracket $bracket): string
    {
        // For PNG export, we return HTML that will be converted to image on the client side
        // using html2canvas or similar JavaScript library
        return $this->generateBracketHtml($bracket);
    }

    /**
     * Export bracket as PDF document.
     * Returns the PDF file content.
     */
    public function exportToPdf(Bracket $bracket): \Barryvdh\DomPDF\PDF
    {
        $html = $this->generateBracketHtml($bracket);
        
        // Generate PDF using DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('a3', 'landscape');
        
        return $pdf;
    }

    /**
     * Generate HTML template for bracket export.
     */
    private function generateBracketHtml(Bracket $bracket): string
    {
        $bracketStructure = $this->bracketService->getBracketStructure($bracket);
        $competition = $bracket->competition;
        $event = $competition->event;
        
        // Get winner if bracket is complete
        $winner = null;
        if ($bracket->isComplete()) {
            $finalMatch = $bracket->matches()
                ->where('round_number', $bracket->total_rounds)
                ->first();
            
            if ($finalMatch && $finalMatch->winner_id) {
                $winner = [
                    'id' => $finalMatch->winner_id,
                    'name' => $finalMatch->winner_id === $finalMatch->participant1_id 
                        ? $finalMatch->participant1_name 
                        : $finalMatch->participant2_name,
                ];
            }
        }

        return View::make('exports.bracket', [
            'bracket' => $bracket,
            'bracketStructure' => $bracketStructure,
            'competition' => $competition,
            'event' => $event,
            'winner' => $winner,
            'exportDate' => now()->format('F j, Y'),
        ])->render();
    }
}
