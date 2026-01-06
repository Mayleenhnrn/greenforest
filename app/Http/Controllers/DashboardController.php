<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'superadmin':
                return $this->superadminDashboard();
            case 'client':
                return $this->clientDashboard();
            case 'participant':
                return $this->participantDashboard();
            default:
                abort(403);
        }
    }

    private function superadminDashboard()
    {
        $stats = [
            'total_clients' => Client::count(),
            'total_events' => Event::count(),
            'total_participants' => Participant::count(),
            'active_events' => Event::where('is_active', true)->count(),
        ];

        $recent_events = Event::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.superadmin', compact('stats', 'recent_events'));
    }

    private function clientDashboard()
    {
        $client = auth()->user()->client;

        if (!$client) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your client profile first.');
        }

        $stats = [
            'total_events' => $client->events()->count(),
            'active_events' => $client->events()->where('is_active', true)->count(),
            'total_participants' => Participant::whereIn('event_id', $client->events()->pluck('id'))->count(),
            'activated_participants' => Participant::whereIn('event_id', $client->events()->pluck('id'))
                ->where('status', 'matched_activated')->count(),
        ];

        $recent_events = $client->events()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.client', compact('stats', 'recent_events'));
    }

    private function participantDashboard()
    {
        $user = auth()->user();

        $my_registrations = Participant::where('email', $user->email)
            ->with('event')
            ->latest()
            ->get();

        return view('dashboard.participant', compact('my_registrations'));
    }
}
