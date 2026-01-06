<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Services\MatchingService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    protected $matchingService;
    protected $qrCodeService;

    public function __construct(MatchingService $matchingService, QRCodeService $qrCodeService)
    {
        $this->matchingService = $matchingService;
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Show the registration form for an event
     */
    public function show(Event $event)
    {
        // Check if event is active and registration is open
        if (!$event->is_active) {
            abort(404, 'Event not found or inactive.');
        }

        // Use the manual control method which handles allow_registration override
        if (!$event->isRegistrationOpenWithManualControl()) {
            return view('registration.closed', compact('event'));
        }

        // Get roster names for the name field dropdown
        // Include both pending and matched_activated so users can retrieve their tickets
        $rosterNames = $event->participants()
            ->where('is_from_roster', true)
            ->whereIn('status', ['pending', 'matched_activated'])
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->pluck('name')
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        // Ensure sport_category field is always included in registration fields
        $registrationFields = $event->registration_fields;
        if (is_string($registrationFields)) {
            $registrationFields = json_decode($registrationFields, true) ?? [];
        }
        
        // Check if sport_category exists in registration fields
        $hasSportCategory = false;
        foreach ($registrationFields as $field) {
            if (is_array($field) && isset($field['name']) && $field['name'] === 'sport_category') {
                $hasSportCategory = true;
                break;
            }
        }
        
        // Add sport_category if it doesn't exist
        if (!$hasSportCategory) {
            $registrationFields[] = [
                'name' => 'sport_category',
                'type' => 'select',
                'label' => 'Sport Category',
                'is_required' => true,
                'options' => ['Badminton', 'Tenis Meja', 'Running', 'No Activity'],
            ];
        }
        
        // Update event's registration fields for the view
        $event->registration_fields = $registrationFields;

        return view('registration.form', compact('event', 'rosterNames'));
    }

    /**
     * Get roster participant data by name (AJAX endpoint)
     */
    public function getRosterData(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        // Check if participant already registered (matched_activated)
        $registeredParticipant = $event->participants()
            ->where('is_from_roster', true)
            ->where('status', 'matched_activated')
            ->where('name', $request->name)
            ->first();

        if ($registeredParticipant && $registeredParticipant->ticket_token) {
            return response()->json([
                'found' => true,
                'already_registered' => true,
                'ticket_url' => route('ticket.show', ['token' => $registeredParticipant->ticket_token]),
                'message' => 'You have already registered! Click below to view your ticket.',
            ]);
        }

        // Check for pending participant
        $participant = $event->participants()
            ->where('is_from_roster', true)
            ->where('status', 'pending')
            ->where('name', $request->name)
            ->first();

        if (!$participant) {
            return response()->json([
                'found' => false,
                'message' => 'Participant not found in roster.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'already_registered' => false,
            'data' => [
                'name' => $participant->name,
                'department' => $participant->department,
                'description' => $participant->description,
                'gender' => $participant->gender,
                'group' => $participant->group,
                'team_name' => $participant->team_name,
            ],
        ]);
    }

    /**
     * Process the registration
     */
    public function store(Request $request, Event $event)
    {
        // Check if event is active and registration is open
        if (!$event->is_active || !$event->isRegistrationOpenWithManualControl()) {
            return redirect()->route('register.show', $event->slug)
                ->with('error', 'Registration is currently closed for this event.');
        }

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
            if (is_array($field)) {
                $fieldName = $field['name'];
                $fieldType = $field['type'] ?? 'text';
            } else {
                // Handle old string-based format for backward compatibility
                $fieldName = $field;
                $fieldType = 'text';
            }

            $rule = ['nullable'];

            // Skip email and phone fields - not required for re-registration
            if (in_array($fieldName, ['email', 'phone'])) {
                continue;
            }

            switch ($fieldType) {
                case 'email':
                case 'phone':
                    continue 2;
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

            // Check if field is required
            $isRequired = false;
            if (is_array($field)) {
                $isRequired = $field['is_required'] ?? false;
            }

            if ($fieldName === 'name') {
                $rules[$fieldName] = ['required', 'string', 'max:255'];
            } elseif ($fieldName === 'department') {
                $rules[$fieldName] = ['required', 'string', 'max:255'];
            } elseif ($fieldName === 'sport_category') {
                $rules[$fieldName] = ['required', 'string', 'in:Badminton,Tenis Meja,Running,No Activity'];
            } else {
                if ($isRequired) {
                    $rule = array_filter($rule, function($r) { return $r !== 'nullable'; });
                    $rule = array_merge(['required'], $rule);
                }
                $rules[$fieldName] = $rule;
            }
        }

        // ALWAYS require sport_category for re-registration
        $rules['sport_category'] = ['required', 'string', 'in:Badminton,Tenis Meja,Running,No Activity'];

        $validatedData = $request->validate($rules);

        // Trim all string values to remove leading/trailing spaces
        $validatedData = array_map(function($value) {
            return is_string($value) ? trim($value) : $value;
        }, $validatedData);

        // Normalize gender if present
        if (isset($validatedData['gender'])) {
            $validatedData['gender'] = Participant::normalizeGender($validatedData['gender']);
        }

        try {
            DB::beginTransaction();

            // STEP 1: Find matching roster participant
            $matchResult = $this->matchingService->findRosterMatch($event, $validatedData);

            if ($matchResult['matched'] && $matchResult['participant']) {
                // STEP 2a: Match found - update the existing roster participant
                $rosterParticipant = $matchResult['participant'];

                // Check if this roster participant was already activated
                if ($rosterParticipant->status === 'matched_activated' || $rosterParticipant->status === 'present') {
                    DB::rollBack();

                    // Redirect to ticket page if already registered
                    if ($rosterParticipant->ticket_token) {
                        return redirect()->route('ticket.show', ['token' => $rosterParticipant->ticket_token])
                            ->with('info', 'You have already completed re-registration for this event. Here is your ticket.');
                    }

                    return redirect()->route('register.show', $event->slug)
                        ->with('error', 'You have already completed re-registration for this event.')
                        ->with('existing_participant', $rosterParticipant);
                }

                // Update roster participant with registration data
                $rosterParticipant->update([
                    'team_name' => $validatedData['team_name'] ?? $rosterParticipant->team_name,
                    'sport_category' => $validatedData['sport_category'] ?? null,
                    'registration_data' => $validatedData,
                    'status' => $matchResult['action'] === 'activate' ? 'matched_activated' : 'pending',
                    'match_score' => $matchResult['score'],
                    'match_notes' => $matchResult['notes'],
                    'registered_at' => now(),
                ]);

                $participant = $rosterParticipant;
                $finalStatus = $participant->status;

                // If matched and activated, generate QR code and ticket
                if ($finalStatus === 'matched_activated') {
                    // Ensure ticket token exists
                    if (!$participant->ticket_token) {
                        $participant->update(['ticket_token' => \Illuminate\Support\Str::random(32)]);
                    }

                    // Generate QR code
                    $this->qrCodeService->generateQRCode($participant);

                    // Update ticket sent timestamp
                    $participant->update(['ticket_sent_at' => now()]);

                    // Refresh participant to get the updated qr_code_path
                    $participant->refresh();
                }

                DB::commit();

                // Redirect to ticket page after successful registration
                if ($finalStatus === 'matched_activated' && $participant->ticket_token) {
                    return redirect()->route('ticket.show', ['token' => $participant->ticket_token])
                        ->with('success', 'Re-registration successful! Your QR code has been generated. Please save or print this ticket.');
                }

                // For other statuses, redirect back to registration form with message
                return redirect()->route('register.show', $event->slug)
                    ->with('success', $this->getSuccessMessage($finalStatus))
                    ->with('participant', $participant);

            } else {
                // STEP 2b: No match found - reject registration
                DB::rollBack();

                $errorMessage = 'Re-registration failed. ';
                if ($matchResult['action'] === 'reject') {
                    $errorMessage .= 'Your name was not found in the event roster, or your information does not match our records. Please contact the registration desk staff for assistance.';
                } else {
                    $errorMessage .= 'Unable to verify your information. Please contact the registration desk staff.';
                }

                return redirect()->route('register.show', $event->slug)
                    ->with('error', $errorMessage)
                    ->with('match_notes', $matchResult['notes']);
            }

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $validatedData
            ]);

            return redirect()->route('register.show', $event->slug)
                ->with('error', 'Registration failed. Please try again or contact the event organizer.');
        }
    }

    /**
     * Get success message based on registration status
     */
    private function getSuccessMessage($status)
    {
        switch ($status) {
            case 'matched_activated':
                return 'Re-registration successful! Your QR code has been generated.';
            case 'pending':
                return 'Re-registration received! We are verifying your information against our participant roster. Please check back later.';
            case 'duplicate':
                return 'You have already completed re-registration for this event.';
            default:
                return 'Re-registration received and is being processed.';
        }
    }
}
