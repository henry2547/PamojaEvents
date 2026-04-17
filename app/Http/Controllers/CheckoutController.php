<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        return view('tickets.show', compact('event'));
    }

    public function store(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'amount' => $event->price ?? 0,
            'status' => 'pending',
            'ticket_code' => strtoupper(Str::random(10)),
        ]);

        // 👉 For now: auto mark as paid (MVP)
        $ticket->update(['status' => 'paid']);

        return redirect()->route('tickets.success', $ticket->ticket_code);
    }

    public function success(string $code)
    {
        $ticket = Ticket::where('ticket_code', $code)->firstOrFail();

        return view('tickets.success', compact('ticket'));
    }
}