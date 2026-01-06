<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Event;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScannerController extends Controller
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Show QR scanner interface
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get events based on user role
        // Show all active events, including past events (for late check-ins)
        if ($user->isSuperadmin()) {
            $events = Event::where('is_active', true)
                ->orderBy('event_date', 'desc')
                ->get();
        } elseif ($user->isClient()) {
            $events = $user->client->events()
                ->where('is_active', true)
                ->orderBy('event_date', 'desc')
                ->get();
        } else {
            abort(403);
        }

        $selectedEvent = null;
        if ($request->has('event_id')) {
            $selectedEvent = $events->where('id', $request->event_id)->first();
        }

        return view('scanner.index', compact('events', 'selectedEvent'));
    }

    /**
     * Process QR code scan
     */
    public function scan(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'event_id' => 'required|exists:events,id',
        ]);

        try {
            // Verify user has access to this event
            $user = auth()->user();
            $event = Event::findOrFail($request->event_id);

            if ($user->isClient() && $event->client_id !== $user->client->id) {
                return response()->json([
                    'success' => false,
                    'error' => 'You do not have access to this event.'
                ], 403);
            }

            // Verify QR code
            $verificationResult = $this->qrCodeService->verifyQRPayload($request->qr_data);

            if (!$verificationResult['valid']) {
                return response()->json([
                    'success' => false,
                    'error' => $verificationResult['error']
                ]);
            }

            $participant = $verificationResult['participant'];

            // Check if participant belongs to the selected event
            if ($participant->event_id != $request->event_id) {
                return response()->json([
                    'success' => false,
                    'error' => 'This ticket is not valid for the selected event.'
                ]);
            }

            // Check if already checked in
            if ($verificationResult['already_checked_in']) {
                return response()->json([
                    'success' => false,
                    'error' => 'Participant already checked in.',
                    'already_checked_in' => true,
                    'checked_in_at' => $verificationResult['checked_in_at']->format('Y-m-d H:i:s'),
                    'participant' => [
                        'name' => $participant->name,
                        'email' => $participant->email,
                    ]
                ]);
            }

            // Perform check-in
            DB::beginTransaction();

            $checkin = Checkin::create([
                'participant_id' => $participant->id,
                'event_id' => $participant->event_id,
                'checked_in_at' => now(),
                'checked_in_by' => $user->name,
                'scanner_device' => $request->userAgent(),
                'ip_address' => $request->ip(),
                'notes' => 'Checked in via QR scanner',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful!',
                'participant' => [
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'phone' => $participant->phone,
                    'company' => $participant->registration_data['company'] ?? null,
                ],
                'checked_in_at' => $checkin->checked_in_at->format('Y-m-d H:i:s'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Check-in failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get event statistics
     */
    public function stats(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
        ]);

        $user = auth()->user();
        $event = Event::findOrFail($request->event_id);

        // Verify access
        if ($user->isClient() && $event->client_id !== $user->client->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_participants' => $event->activatedParticipants()->count(),
            'checked_in' => $event->checkins()->count(),
            'pending_checkin' => $event->activatedParticipants()->count() - $event->checkins()->count(),
            'recent_checkins' => $event->checkins()
                ->with('participant')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($checkin) {
                    return [
                        'name' => $checkin->participant->name,
                        'department' => $checkin->participant->department ?? 'N/A',
                        'checked_in_at' => $checkin->checked_in_at->format('H:i:s'),
                    ];
                }),
        ];

        return response()->json($stats);
    }
}
