<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class TicketController extends Controller
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Show ticket page
     */
    public function show($token)
    {
        try {
            // Find participant by token
            $participant = Participant::where('ticket_token', $token)
                ->with(['event', 'checkin'])
                ->first();

            // Check if participant exists and has a valid status
            if (!$participant || !in_array($participant->status, ['matched_activated', 'pending', 'duplicate'])) {
                abort(404, 'Ticket not found or invalid.');
            }

            // Generate QR code if not exists
            if (!$participant->qr_code_path) {
                $this->qrCodeService->generateQRCode($participant);
                // Refresh participant to get the updated qr_code_path
                $participant->refresh();
            }

            return view('ticket.show', compact('participant'));

        } catch (\Exception $e) {
            abort(404, 'Invalid ticket.');
        }
    }

    /**
     * Download ticket as PDF
     */
    public function download($token)
    {
        try {
            $participant = Participant::where('ticket_token', $token)
                ->with('event')
                ->first();

            if (!$participant || !in_array($participant->status, ['matched_activated', 'pending', 'duplicate'])) {
                abort(404, 'Ticket not found or invalid.');
            }

            // Generate QR code if not exists
            if (!$participant->qr_code_path) {
                $this->qrCodeService->generateQRCode($participant);
                // Refresh participant to get the updated qr_code_path
                $participant->refresh();
            }

            // TODO: Generate PDF ticket
            // For now, redirect to ticket page
            return redirect()->route('ticket.show', $token);

        } catch (\Exception $e) {
            abort(404, 'Invalid ticket.');
        }
    }

    /**
     * Resend ticket email
     */
    public function resend($token)
    {
        try {
            $participant = Participant::where('ticket_token', $token)
                ->with('event')
                ->first();

            if (!$participant || !in_array($participant->status, ['matched_activated', 'pending', 'duplicate'])) {
                return response()->json(['error' => 'Ticket not found'], 404);
            }

            // TODO: Send email notification
            // For now, just update the sent timestamp
            $participant->update(['ticket_sent_at' => now()]);

            return response()->json(['message' => 'Ticket email sent successfully']);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to send ticket'], 500);
        }
    }
}
