<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParticipantController extends Controller
{
    /**
     * Display participants for an event
     */
    public function index(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $query = $event->participants();

        // Apply filters
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('department')) {
            $query->where('department', 'like', '%' . $request->department . '%');
        }

        if ($request->filled('sport_category')) {
            $query->where('sport_category', $request->sport_category);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $participants = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => $event->participants()->count(),
            'roster' => $event->rosterParticipants()->count(),
            'registered' => $event->registeredParticipants()->count(),
            'pending' => $event->participants()->where('status', 'pending')->count(),
            'activated' => $event->activatedParticipants()->count(),
            'duplicate' => $event->participants()->where('status', 'duplicate')->count(),
            'rejected' => $event->participants()->where('status', 'rejected')->count(),
        ];

        // Get unique values for filter dropdowns
        $departments = $event->participants()->whereNotNull('department')->distinct()->pluck('department')->sort();
        $sportCategories = $event->participants()->whereNotNull('sport_category')->distinct()->pluck('sport_category')->sort();
        $genders = $event->participants()->whereNotNull('gender')->distinct()->pluck('gender')->sort();

        return view('client.participants.index', compact('event', 'participants', 'stats', 'departments', 'sportCategories', 'genders'));
    }

    /**
     * Store a newly created participant in storage.
     */
    public function store(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $rules = [];
        $fieldNames = [];
        foreach ($event->registration_fields as $field) {
            if (is_array($field)) {
                $fieldName = $field['name'];
                $fieldType = $field['type'];
            } else {
                // Handle old string-based format for backward compatibility
                $fieldName = $field;
                $fieldType = 'text'; // Default type
            }

            $fieldNames[] = $fieldName;
            $rule = ['nullable'];

            switch ($fieldType) {
                case 'email':
                    $rules[$fieldName] = ['required', 'email', 'max:255'];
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

            if ($fieldName === 'name') {
                $rules[$fieldName] = ['required', 'string', 'max:255'];
            } elseif ($fieldName === 'department') {
                $rules[$fieldName] = ['required', 'string', 'max:255'];
            } elseif ($fieldName === 'email') {
                // Make email optional for manual participant entry
                $rules[$fieldName] = ['nullable', 'email', 'max:255'];
            } else {
                $rules[$fieldName] = $rule;
            }
        }

        $validatedData = $request->validate($rules);

        // Trim all string values to remove leading/trailing spaces
        $validatedData = array_map(function($value) {
            return is_string($value) ? trim($value) : $value;
        }, $validatedData);

        // Check if participant already exists (by name and department)
        if (!empty($validatedData['name']) && !empty($validatedData['department'])) {
            $existingParticipant = $event->participants()
                ->where('name', $validatedData['name'])
                ->where('department', $validatedData['department'])
                ->first();

            if ($existingParticipant) {
                return redirect()->back()
                    ->with('error', 'Participant with this name and department already exists for this event.')
                    ->withInput();
            }
        }

        $coreData = [
            'event_id' => $event->id,
            'name' => $validatedData['name'],
            'email' => !empty($validatedData['email']) ? $validatedData['email'] : null,
            'phone' => !empty($validatedData['phone']) ? $validatedData['phone'] : null,
            'department' => !empty($validatedData['department']) ? $validatedData['department'] : null,
            'description' => !empty($validatedData['description']) ? $validatedData['description'] : null,
            'gender' => !empty($validatedData['gender']) ? $validatedData['gender'] : null,
            'group' => !empty($validatedData['group']) ? $validatedData['group'] : null,
            'status' => 'pending',
            'is_from_roster' => true, // Manually added are considered part of the roster
            'ticket_token' => Str::random(32),
        ];

        $registrationData = collect($validatedData)->except(['name', 'email', 'phone', 'department', 'description', 'gender', 'group'])->toArray();
        $coreData['registration_data'] = $registrationData;
        $coreData['roster_data'] = $validatedData;

        Participant::create($coreData);

        return redirect()->route('client.events.participants.index', $event)
            ->with('success', 'Participant added successfully.');
    }

    /**
     * Upload participant roster (preview only)
     */
    public function upload(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $request->validate([
            'roster_file' => 'required|file|mimes:csv,txt|max:2048',
            'has_header' => 'boolean',
        ]);

        try {
            $file = $request->file('roster_file');
            $hasHeader = $request->boolean('has_header', true);

            // Read CSV file
            $csvData = array_map('str_getcsv', file($file->getPathname()));

            if ($hasHeader) {
                $headers = array_shift($csvData);
            } else {
                // Default headers based on registration fields
                $headers = [];
                foreach ($event->registration_fields as $field) {
                    if (is_array($field)) {
                        $headers[] = $field['name'];
                    } else {
                        $headers[] = $field;
                    }
                }
            }

            $previewData = [];
            $errors = [];

            foreach ($csvData as $rowIndex => $row) {
                try {
                    // Map CSV columns to data
                    $data = array_combine($headers, $row);

                    // Validate required fields (only name and department are required)
                    if (empty($data['name']) || empty($data['department'])) {
                        $errors[] = "Row " . ($rowIndex + 1) . ": Name and department are required";
                        continue;
                    }

                    // Check if participant already exists (by name and department)
                    $existingParticipant = $event->participants()
                        ->where('name', $data['name'])
                        ->where('department', $data['department'])
                        ->first();

                    $previewData[] = [
                        'row' => $rowIndex + 1,
                        'data' => $data,
                        'status' => $existingParticipant ? 'exists' : 'new',
                        'existing_participant' => $existingParticipant
                    ];

                } catch (\Exception $e) {
                    $errors[] = "Row " . ($rowIndex + 1) . ": " . $e->getMessage();
                }
            }

            // Store preview data in session
            session([
                'roster_preview' => [
                    'event_id' => $event->id,
                    'headers' => $headers,
                    'data' => $previewData,
                    'errors' => $errors
                ]
            ]);

            return redirect()->route('client.events.participants.preview', $event)
                ->with('success', 'Roster uploaded successfully. Please review and generate participants.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to upload roster: ' . $e->getMessage());
        }
    }

    /**
     * Show roster preview before generating participants
     */
    public function preview(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $previewData = session('roster_preview');

        if (!$previewData || $previewData['event_id'] !== $event->id) {
            return redirect()->route('client.events.participants.index', $event)
                ->with('error', 'No roster data found. Please upload a file first.');
        }

        return view('client.participants.preview', compact('event', 'previewData'));
    }

    /**
     * Generate participants from uploaded roster
     */
    public function generate(Request $request, Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        $previewData = session('roster_preview');

        \Log::info('Generate method called', [
            'event_id' => $event->id,
            'has_preview_data' => !empty($previewData),
            'preview_event_id' => $previewData['event_id'] ?? null
        ]);

        if (!$previewData || $previewData['event_id'] !== $event->id) {
            \Log::warning('No roster preview data found in session');
            return redirect()->route('client.events.participants.index', $event)
                ->with('error', 'No roster data found. Please upload a file first.');
        }

        $selectedRows = $request->input('selected_rows', []);

        \Log::info('Selected rows', [
            'selected_rows' => $selectedRows,
            'count' => count($selectedRows)
        ]);

        if (empty($selectedRows)) {
            \Log::warning('No rows selected');
            return redirect()->back()
                ->with('error', 'Please select at least one participant to generate.');
        }

        try {
            DB::beginTransaction();

            $imported = 0;
            $errors = [];

            \Log::info('Starting participant generation', [
                'total_rows_to_process' => count($selectedRows)
            ]);

            foreach ($selectedRows as $rowIndex) {
                // Convert to integer to match the row number in preview data
                $rowIndex = (int) $rowIndex;
                $rowData = collect($previewData['data'])->firstWhere('row', $rowIndex);

                \Log::info("Processing row {$rowIndex}", [
                    'found' => !empty($rowData),
                    'status' => $rowData['status'] ?? 'unknown'
                ]);

                if (!$rowData || $rowData['status'] === 'exists') {
                    \Log::info("Skipping row {$rowIndex} - already exists or not found");
                    continue;
                }

                try {
                    $data = $rowData['data'];

                    // Trim all string values to remove leading/trailing spaces
                    $data = array_map(function($value) {
                        return is_string($value) ? trim($value) : $value;
                    }, $data);

                    // Normalize gender value (M -> Male, F -> Female, etc.)
                    $normalizedGender = Participant::normalizeGender($data['gender'] ?? null);

                    \Log::info("Creating participant from row {$rowIndex}", [
                        'name' => $data['name'] ?? 'N/A',
                        'department' => $data['department'] ?? 'N/A',
                        'original_gender' => $data['gender'] ?? 'N/A',
                        'normalized_gender' => $normalizedGender ?? 'N/A'
                    ]);

                    // Create new roster entry
                    $participant = Participant::create([
                        'event_id' => $event->id,
                        'name' => $data['name'],
                        'email' => !empty($data['email']) ? $data['email'] : null,
                        'phone' => !empty($data['phone']) ? $data['phone'] : null,
                        'department' => !empty($data['department']) ? $data['department'] : null,
                        'description' => !empty($data['description']) ? $data['description'] : null,
                        'gender' => $normalizedGender,
                        'group' => !empty($data['group']) ? $data['group'] : null,
                        'registration_data' => collect($data)->except(['name', 'email', 'phone', 'department', 'description', 'gender', 'group'])->toArray(),
                        'roster_data' => $data,
                        'status' => 'pending',
                        'is_from_roster' => true,
                        'ticket_token' => Str::random(32),
                    ]);

                    \Log::info("Participant created successfully", [
                        'participant_id' => $participant->id,
                        'name' => $participant->name
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . $rowIndex . ": " . $e->getMessage();
                    \Log::error("Failed to create participant from row {$rowIndex}", [
                        'error' => $e->getMessage(),
                        'data' => $data ?? null,
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }

            \Log::info('Generation complete', [
                'imported' => $imported,
                'errors' => count($errors)
            ]);

            // Enable registration if roster generated successfully
            if ($imported > 0) {
                $event->update(['allow_registration' => true]);
                \Log::info('Registration enabled for event', ['event_id' => $event->id]);
            }

            DB::commit();
            \Log::info('Transaction committed successfully');

            // Clear session data
            session()->forget('roster_preview');

            $message = "Successfully generated {$imported} participants.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " errors occurred.";
            }

            return redirect()->route('client.events.participants.index', $event)
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to generate participants', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate participants: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified participant.
     */
    public function edit(Event $event, Participant $participant)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Ensure the participant belongs to the event
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        return view('client.participants.edit', compact('event', 'participant'));
    }

    /**
     * Update the specified participant in storage.
     */
    public function update(Request $request, Event $event, Participant $participant)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Ensure the participant belongs to the event
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        // Build validation rules dynamically
        $rules = [
            'status' => ['required', 'in:pending,matched_activated,duplicate,rejected'],
            'is_from_roster' => ['required', 'boolean'],
        ];

        foreach ($event->registration_fields as $field) {
            if (is_array($field)) {
                $fieldName = $field['name'];
                $fieldType = $field['type'] ?? 'text';
            } else {
                // Handle old string-based format for backward compatibility
                $fieldName = $field;
                $fieldType = 'text';
            }

            $rule = ['nullable'];

            switch ($fieldType) {
                case 'email':
                    $rule = ['required', 'email', 'max:255'];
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

            if ($fieldName === 'name') {
                $rules[$fieldName] = ['required', 'string', 'max:255'];
            } elseif ($fieldName === 'email') {
                // Make email optional for manual participant entry
                $rules[$fieldName] = ['nullable', 'email', 'max:255', 'unique:participants,email,' . $participant->id . ',id,event_id,' . $event->id];
            } else {
                $rules[$fieldName] = $rule;
            }
        }

        $validatedData = $request->validate($rules);

        $coreData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'] ?? null,
            'status' => $validatedData['status'],
            'is_from_roster' => $validatedData['is_from_roster'],
        ];

        $registrationData = collect($validatedData)->except(['name', 'email', 'phone', 'status', 'is_from_roster'])->toArray();

        // Update registration_data or roster_data based on participant type
        if ($validatedData['is_from_roster']) {
            $coreData['roster_data'] = array_merge(
                ['name' => $validatedData['name'], 'email' => $validatedData['email'], 'phone' => $validatedData['phone'] ?? null],
                $registrationData
            );
        } else {
            $coreData['registration_data'] = $registrationData;
        }

        $participant->update($coreData);

        return redirect()->route('client.events.participants.index', $event)
            ->with('success', 'Participant updated successfully.');
    }

    /**
     * Remove the specified participant from storage.
     */
    public function destroy(Event $event, Participant $participant)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Ensure the participant belongs to the event
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        $participant->delete();

        return redirect()->route('client.events.participants.index', $event)
            ->with('success', 'Participant deleted successfully.');
    }

    /**
     * Download roster template
     */
    public function downloadTemplate(Event $event)
    {
        // Ensure the event belongs to the current client
        if ($event->client_id !== auth()->user()->client->id) {
            abort(403);
        }

        // Extract field names from registration_fields
        $headers = [];
        foreach ($event->registration_fields as $field) {
            if (is_array($field)) {
                $headers[] = $field['name'];
            } else {
                $headers[] = $field;
            }
        }

        // Create CSV content
        $csvContent = implode(',', $headers) . "\n";

        // Add sample data with new department-based fields
        $sampleData = [
            'name' => 'John Doe',
            'department' => 'IT',
            'description' => 'Senior Developer',
            'gender' => 'Male',
            'group' => 'Team A',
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
}
