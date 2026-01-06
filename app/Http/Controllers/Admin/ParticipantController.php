<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Event $event)
    {
        $participants = $event->participants()->latest()->paginate(50);

        return view('admin.participants.index', compact('event', 'participants'));
    }
}
