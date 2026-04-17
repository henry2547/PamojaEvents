<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index(string $current_team)
    {
        // 1. Resolve team by slug (IMPORTANT FIX)
        $team = Team::where('slug', $current_team)->firstOrFail();

        // 2. Base query uses REAL team ID
        $baseQuery = Event::where('team_id', $team->id);

        return view('dashboard', [
            'current_team' => $current_team,

            // 📊 STATS
            'totalEvents' => $baseQuery->count(),
            'activeEvents' => (clone $baseQuery)->where('status', 'active')->count(),
            'draftEvents' => (clone $baseQuery)->where('status', 'draft')->count(),
            'completedEvents' => (clone $baseQuery)->where('status', 'completed')->count(),

            // 💰 REVENUE
            'revenue' => (clone $baseQuery)->sum('price'),

            // 📅 RECENT EVENTS
            'events' => (clone $baseQuery)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}