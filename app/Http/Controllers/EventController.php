<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * LIST EVENTS
     */
    public function index(string $current_team, Request $request)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        $query = Event::where('team_id', $team->id);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        match ($request->get('sort')) {
            'oldest' => $query->oldest('event_date'),
            'revenue' => $query->orderBy('price', 'desc'),
            default => $query->latest('event_date'),
        };

        $events = $query->paginate(10)->withQueryString();

        return view('events.index', compact('events', 'current_team', 'team'));
    }

    /**
     * CREATE VIEW
     */
    public function create(string $current_team)
    {
        return view('events.create', compact('current_team'));
    }

    /**
     * STORE EVENT
     */
    public function store(Request $request, string $current_team)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:draft,active,completed'],
            'date' => ['required', 'date'],
            'time' => ['nullable'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'banner' => ['nullable', 'image', 'max:2048'],
        ]);

        $bannerPath = $request->file('banner')
            ? $request->file('banner')->store('event-banners', 'public')
            : null;

        Event::create([
            'team_id' => $team->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'],
            'status' => $validated['status'],
            'event_date' => $validated['date'],
            'event_time' => $validated['time'] ?? null,
            'price' => $validated['price'] ?? 0,
            'banner' => $bannerPath,
            'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
        ]);

        return redirect()
            ->route('events.index', $current_team)
            ->with('success', 'Event created successfully!');
    }

    /**
     * SHOW SINGLE EVENT (UPDATED 🚀)
     */
    public function show(string $current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        abort_unless($event->team_id === $team->id, 403);

        $event->loadCount('tickets');

        return view('events.show', compact('event', 'current_team', 'team'));
    }

    /**
     * EDIT VIEW
     */
    public function edit(string $current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        abort_unless($event->team_id === $team->id, 403);

        return view('events.edit', compact('event', 'current_team', 'team'));
    }

    /**
     * UPDATE EVENT
     */
    public function update(Request $request, string $current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        abort_unless($event->team_id === $team->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:draft,active,completed'],
            'date' => ['required', 'date'],
            'time' => ['nullable'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'banner' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('banner')) {
            $event->banner = $request->file('banner')->store('event-banners', 'public');
        }

        $event->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'],
            'status' => $validated['status'],
            'event_date' => $validated['date'],
            'event_time' => $validated['time'] ?? null,
            'price' => $validated['price'] ?? 0,
        ]);

        return redirect()
            ->route('events.index', $current_team)
            ->with('success', 'Event updated successfully!');
    }

    /**
     * DELETE EVENT
     */
    public function destroy(string $current_team, Event $event)
    {
        $team = Team::where('slug', $current_team)->firstOrFail();

        abort_unless($event->team_id === $team->id, 403);

        $event->delete();

        return redirect()
            ->route('events.index', $current_team)
            ->with('success', 'Event deleted successfully!');
    }
}