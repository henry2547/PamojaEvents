<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index($current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        if ($event->team_id !== $team->id) {
            abort(403);
        }

        return view('events.scanner', [
            'event' => $event,
            'current_team' => $team,
        ]);
    }

    public function verify(Request $request, $current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        if ($event->team_id !== $team->id) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        // ✅ Clean input properly
        $value = (string) $request->input('code');
        $value = trim($value);
        $value = preg_replace('/\s+/', '', $value);

        if (!$value) {
            return response()->json(['status' => 'invalid']);
        }

        // ✅ Find ticket
        $ticket = Ticket::where('ticket_code', $value)
            ->where('event_id', $event->id)
            ->first();

        if (!$ticket) {
            return response()->json(['status' => 'invalid']);
        }

        // ✅ If already used
        if ($ticket->status === 'approved') {
            return response()->json([
                'status' => 'used',
                'scanned_at' => $ticket->updated_at,
            ]);
        }

        // ✅ ATOMIC UPDATE (prevents double scan)
        $updated = Ticket::where('id', $ticket->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'approved',
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return response()->json([
                'status' => 'used',
                'scanned_at' => $ticket->updated_at,
            ]);
        }

        return response()->json([
            'status' => 'approved',
            'ticket_code' => $ticket->ticket_code,
            'scanned_at' => now(),
        ]);
    }
}