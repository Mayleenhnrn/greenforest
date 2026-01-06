<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Event;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add division field to existing events that don't have it
        $events = Event::all();

        foreach ($events as $event) {
            $registrationFields = $event->registration_fields ?? [];

            // Check if division field already exists
            $hasDivisionField = collect($registrationFields)->contains('name', 'division');

            if (!$hasDivisionField) {
                // Add division field after email field (index 2)
                $divisionField = [
                    'name' => 'division',
                    'type' => 'select',
                    'label' => 'Division',
                    'is_required' => true,
                    'options' => [
                        'Marketing',
                        'Sales',
                        'IT',
                        'HR',
                        'Finance',
                        'Operations',
                        'Customer Service',
                        'Research & Development',
                        'Legal',
                        'Administration',
                        'Production',
                        'Quality Assurance'
                    ]
                ];

                // Insert division field at index 2 (after name and email)
                array_splice($registrationFields, 2, 0, [$divisionField]);

                // Update the event
                $event->update(['registration_fields' => $registrationFields]);

                echo "Added division field to event: {$event->name}\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove division field from all events
        $events = Event::all();

        foreach ($events as $event) {
            $registrationFields = $event->registration_fields ?? [];

            // Remove division field
            $filteredFields = collect($registrationFields)->reject(function ($field) {
                return $field['name'] === 'division';
            })->values()->toArray();

            if (count($filteredFields) !== count($registrationFields)) {
                $event->update(['registration_fields' => $filteredFields]);
                echo "Removed division field from event: {$event->name}\n";
            }
        }
    }
};
