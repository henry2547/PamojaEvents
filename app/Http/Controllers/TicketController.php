<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * SHOW ALL TICKETS (TEAM AREA)
     */
    public function index(string $current_team, Request $request)
    {
        $query = Ticket::query();

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('ticket_code', 'like', "%{$search}%");
            });
        }

        // 📊 SORT
        $sort = $request->get('sort', 'latest');

        if ($sort === 'oldest') {
            $query->oldest();
        } elseif ($sort === 'name') {
            $query->orderBy('name');
        } elseif ($sort === 'status') {
            $query->orderBy('status');
        } else {
            $query->latest();
        }

        // 📄 PAGINATION
        $tickets = $query->paginate(10)->withQueryString();

        return view('tickets.index', compact('tickets', 'current_team'));
    }

    /**
     * VIEW SINGLE TICKET
     */
    public function view(string $code)
    {
        $ticket = Ticket::with('event')
            ->where('ticket_code', $code)
            ->firstOrFail();

        return view('tickets.view', compact('ticket'));
    }

    /**
     * CHECKOUT PAGE
     */
    public function checkout(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        return view('tickets.checkout', compact('event'));
    }

    /**
     * STORE TICKET
     */
    public function store(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        $exists = Ticket::where('event_id', $event->id)
            ->where(function ($q) use ($request) {
                $q->where('email', $request->email);

                if ($request->filled('phone')) {
                    $q->orWhere('phone', $request->phone);
                }
            })
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'email' => 'You already registered for this event using this email or phone.'
            ])->withInput();
        }

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'amount' => $event->price ?? 0,
            'ticket_code' => strtoupper(Str::random(10)),
            'status' => 'pending'
        ]);

        return redirect()->route('tickets.success', $ticket->ticket_code);
    }

    /**
     * SUCCESS PAGE
     */
    public function success(string $code)
    {
        $ticket = Ticket::with('event')
            ->where('ticket_code', $code)
            ->firstOrFail();

        return view('tickets.success', compact('ticket'));
    }
}