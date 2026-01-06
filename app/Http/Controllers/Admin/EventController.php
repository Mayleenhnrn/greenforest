<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Event;
use App\Models\Participant;
use App\Services\MatchingService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventController extends Controller
{
    protected $matchingService;
    protected $qrCodeService;

    public function __construct(MatchingService $matchingService, QRCodeService $qrCodeService)
    {
        $this->matchingService = $matchingService;
        $this->qrCodeService = $qrCodeService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::with('client')->latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        return view('admin.events.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date|after:now',
            'venue' => 'required|string|max:255',
            'venue_address' => 'nullable|string',
        ]);

        // Use fixed registration fields for all events
        $registrationFields = Event::getFixedRegistrationFields();

        $event = Event::create([
            'client_id' => $request->client_id,
            'name' => $request->name,
            'description' => $request->description,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'event_date' => $request->event_date,
            'venue' => $request->venue,
            'venue_address' => $request->venue_address,
            'registration_fields' => $registrationFields,
            'is_active' => true,
            'allow_registration' => false,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $event->load('client');
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $clients = Client::all();
        return view('admin.events.edit', compact('event', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'venue_address' => 'nullable|string',
            'registration_start' => 'nullable|date',
            'registration_end' => 'nullable|date|after_or_equal:registration_start',
            'max_participants' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
            'registration_fields' => 'required|array|min:1',
            'is_active' => 'boolean',
            'allow_registration' => 'boolean',
        ]);

        $event->update([
            'client_id' => $request->client_id,
            'name' => $request->name,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'venue' => $request->venue,
            'venue_address' => $request->venue_address,
            'registration_start' => $request->registration_start,
            'registration_end' => $request->registration_end,
            'max_participants' => $request->max_participants,
            'instructions' => $request->instructions,
            'registration_fields' => $request->registration_fields,
            'is_active' => $request->boolean('is_active'),
            'allow_registration' => $request->boolean('allow_registration'),
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    /**
     * Download roster template
     */
    public function downloadTemplate(Event $event)
    {
        $headers = $event->registration_fields;

        $csvContent = implode(',', $headers) . "\n";

        $sampleData = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+6281234567890',
            'company' => 'Example Corp',
            'birth_date' => '1990-01-01',
            'category' => 'VIP',
            'notes' => 'Sample participant',
        ];

        $sampleRow = [];
        foreach ($headers as $header) {
            $sampleRow[] = $sampleData[$header] ?? '';
        }

        $csvContent .= implode(',', $sampleRow) . "\n";

        $filename = 'roster_template_' . $event->slug . '.csv';

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Toggle manual registration control for an event
     */
    public function toggleRegistration(Request $request, Event $event)
    {
        $request->validate([
            'action' => 'required|in:open,close,auto',
        ]);

        $action = $request->input('action');

        switch ($action) {
            case 'open':
                $event->update([
                    'registration_manually_opened' => true,
                    'registration_manually_closed' => false,
                    'manual_control_updated_at' => now(),
                    'manual_control_updated_by' => auth()->id(),
                ]);
                $message = 'Registration manually opened for ' . $event->name;
                break;

            case 'close':
                $event->update([
                    'registration_manually_opened' => false,
                    'registration_manually_closed' => true,
                    'manual_control_updated_at' => now(),
                    'manual_control_updated_by' => auth()->id(),
                ]);
                $message = 'Registration manually closed for ' . $event->name;
                break;

            case 'auto':
                $event->update([
                    'registration_manually_opened' => false,
                    'registration_manually_closed' => false,
                    'manual_control_updated_at' => now(),
                    'manual_control_updated_by' => auth()->id(),
                ]);
                $message = 'Registration returned to automatic control for ' . $event->name;
                break;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $event->getRegistrationStatusText(),
                'is_open' => $event->isRegistrationOpenWithManualControl(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Show registration form for superadmin guest registration
     */
    public function showRegistration(Event $event)
    {
        return view('admin.events.register', compact('event'));
    }

    /**
     * Process guest registration by superadmin
     */
    public function storeRegistration(Request $request, Event $event)
    {
        // Build validation rules based on event registration fields
        $rules = [];
        $registrationFields = $event->registration_fields;
        if (is_string($registrationFields)) {
            $registrationFields = json_decode($registrationFields, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $registrationFields = [];
            }
        }

        foreach ($registrationFields as $field) {
            $fieldName = $field['name'];
            $fieldType = $field['type'];
            // For admin guest registration, only name is required, email is optional
            $isRequired = $field['is_required'] ?? in_array($fieldName, ['name', 'division']);

            $rule = [];
            if ($isRequired) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }

            switch ($fieldType) {
                case 'email':
                    $rule[] = 'email';
                    break;
                case 'number':
                    $rule[] = 'numeric';
                    break;
                case 'date':
                    $rule[] = 'date';
                    break;
                default:
                    $rule[] = 'string';
                    $rule[] = 'max:255';
                    break;
            }

            $rules[$fieldName] = implode('|', $rule);
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            // Create participant
            $participant = Participant::create([
                'event_id' => $event->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'division' => $validated['division'] ?? null,
                'registration_data' => $validated,
                'status' => 'matched_activated', // Auto-activate for superadmin registrations
                'registered_by_admin' => true,
                'registered_by_user_id' => auth()->id(),
            ]);

            // Try to match with roster if available
            $matchResult = $this->matchingService->matchParticipant($participant);

            // Update participant based on match result
            $participant->update([
                'status' => $matchResult['status'],
                'match_score' => $matchResult['score'] ?? null,
                'match_notes' => $matchResult['notes'] ?? null,
            ]);

            // Generate QR code for activated participants
            if ($participant->status === 'matched_activated') {
                $this->qrCodeService->generateQRCode($participant);
                $participant->update(['ticket_sent_at' => now()]);

                // Refresh participant to get the updated qr_code_path
                $participant->refresh();
            }

            DB::commit();

            return redirect()->route('admin.events.register', $event)
                ->with('success', 'Guest registration completed successfully!')
                ->with('participant', $participant);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('admin.events.register', $event)
                ->with('error', 'Registration failed. Please try again.');
        }
    }
}
