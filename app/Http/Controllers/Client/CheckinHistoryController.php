<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Checkin;
use Illuminate\Http\Request;

class CheckinHistoryController extends Controller
{
    /**
     * Display check-in history for an event
     */
    public function index(Request $request, Event $event)
    {
        // Verify user has access to this event
        $user = auth()->user();
        
        if ($user->isClient() && $event->client_id !== $user->client->id) {
            abort(403, 'You do not have access to this event.');
        }

        // Get filters from request
        $filters = [
            'search' => $request->input('search'),
            'sport_category' => $request->input('sport_category'),
            'department' => $request->input('department'),
            'gender' => $request->input('gender'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        // Build query
        $query = Checkin::with(['participant', 'event'])
            ->where('event_id', $event->id)
            ->orderBy('checked_in_at', 'desc');

        // Apply filters
        if ($filters['search']) {
            $query->whereHas('participant', function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            });
        }

        if ($filters['sport_category']) {
            $query->whereHas('participant', function ($q) use ($filters) {
                $q->where('sport_category', $filters['sport_category']);
            });
        }

        if ($filters['department']) {
            $query->whereHas('participant', function ($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
        }

        if ($filters['gender']) {
            $query->whereHas('participant', function ($q) use ($filters) {
                $q->where('gender', $filters['gender']);
            });
        }

        if ($filters['date_from']) {
            $query->whereDate('checked_in_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to']) {
            $query->whereDate('checked_in_at', '<=', $filters['date_to']);
        }

        $checkins = $query->paginate(20)->withQueryString();

        // Get unique values for filter dropdowns from checked-in participants
        $sportCategories = Checkin::where('checkins.event_id', $event->id)
            ->join('participants', 'checkins.participant_id', '=', 'participants.id')
            ->whereNotNull('participants.sport_category')
            ->distinct()
            ->pluck('participants.sport_category')
            ->sort();

        $departments = Checkin::where('checkins.event_id', $event->id)
            ->join('participants', 'checkins.participant_id', '=', 'participants.id')
            ->whereNotNull('participants.department')
            ->distinct()
            ->pluck('participants.department')
            ->sort();

        $genders = Checkin::where('checkins.event_id', $event->id)
            ->join('participants', 'checkins.participant_id', '=', 'participants.id')
            ->whereNotNull('participants.gender')
            ->distinct()
            ->pluck('participants.gender')
            ->sort();

        // Get statistics
        $stats = [
            'total_checkins' => Checkin::where('event_id', $event->id)->count(),
            'total_participants' => $event->activatedParticipants()->count(),
            'checkin_rate' => 0,
            'by_sport' => [],
            'by_department' => [],
        ];

        if ($stats['total_participants'] > 0) {
            $stats['checkin_rate'] = round(($stats['total_checkins'] / $stats['total_participants']) * 100, 1);
        }

        // Get check-ins by sport category
        $stats['by_sport'] = Checkin::where('checkins.event_id', $event->id)
            ->join('participants', 'checkins.participant_id', '=', 'participants.id')
            ->selectRaw('participants.sport_category, COUNT(*) as count')
            ->whereNotNull('participants.sport_category')
            ->groupBy('participants.sport_category')
            ->pluck('count', 'sport_category')
            ->toArray();

        // Get check-ins by department
        $stats['by_department'] = Checkin::where('checkins.event_id', $event->id)
            ->join('participants', 'checkins.participant_id', '=', 'participants.id')
            ->selectRaw('participants.department, COUNT(*) as count')
            ->whereNotNull('participants.department')
            ->groupBy('participants.department')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'department')
            ->toArray();

        return view('client.checkins.index', compact('event', 'checkins', 'filters', 'stats', 'sportCategories', 'departments', 'genders'));
    }

    /**
     * Export check-in history to CSV
     */
    public function export(Event $event)
    {
        // Verify user has access to this event
        $user = auth()->user();
        
        if ($user->isClient() && $event->client_id !== $user->client->id) {
            abort(403, 'You do not have access to this event.');
        }

        $checkins = Checkin::with(['participant', 'event'])
            ->where('event_id', $event->id)
            ->orderBy('checked_in_at', 'desc')
            ->get();

        $filename = 'checkin-history-' . $event->slug . '-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($checkins) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Check-in ID',
                'Participant Name',
                'Sport Category',
                'Department',
                'Gender',
                'Description',
                'Group',
                'Check-in Date',
                'Check-in Time',
                'Checked In By (Staff)',
                'Scanner Device',
                'IP Address',
                'Notes',
            ]);

            // Add data rows
            foreach ($checkins as $checkin) {
                fputcsv($file, [
                    $checkin->id,
                    $checkin->participant->name,
                    $checkin->participant->sport_category ?? 'N/A',
                    $checkin->participant->department ?? 'N/A',
                    $checkin->participant->gender ?? 'N/A',
                    $checkin->participant->description ?? 'N/A',
                    $checkin->participant->group ?? 'N/A',
                    $checkin->checked_in_at->format('Y-m-d'),
                    $checkin->checked_in_at->format('H:i:s'),
                    $checkin->checked_in_by ?? 'N/A',
                    $checkin->scanner_device ?? 'N/A',
                    $checkin->ip_address ?? 'N/A',
                    $checkin->notes ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
