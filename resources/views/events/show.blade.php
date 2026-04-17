<x-layouts::app :title="$event->title">

    <div class="max-w-6xl mx-auto px-4 py-6 space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    {{ $event->title }}
                </h1>

                <p class="text-sm text-gray-500 flex items-center gap-2 mt-1">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <circle cx="10" cy="10" r="10" />
                    </svg>
                    Live event dashboard
                </p>
            </div>

            <div class="flex items-center gap-2">

                <!-- SHARE -->
                <button onclick="shareEvent()"
                    class="px-4 py-2 text-sm rounded-xl border hover:bg-gray-50 flex items-center gap-2 transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="M4 12v.01M12 20v.01M20 12v.01M12 4v.01M6.343 6.343l.01.01M17.657 17.657l.01.01M6.343 17.657l.01-.01M17.657 6.343l.01-.01" />
                    </svg>

                    <span id="shareText">Share</span>
                </button>

                <!-- EDIT -->
                <a href="{{ route('events.edit', [$current_team, $event]) }}"
                    class="px-4 py-2 text-sm rounded-xl border hover:bg-gray-50 transition flex items-center gap-2">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11 15l-4 1 1-4 7.586-7.586z" />
                    </svg>

                    Edit
                </a>

                <!-- BACK -->
                <a href="{{ route('events.index', $current_team) }}"
                    class="text-sm text-gray-500 hover:underline flex items-center gap-1">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>

                    Back
                </a>

            </div>
        </div>

        <!-- TOP STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- TICKETS -->
            <div class="rounded-2xl border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500 flex items-center gap-2">
                        🎟 Tickets Sold
                    </p>

                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6M9 8h6M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z" />
                    </svg>
                </div>

                <p class="text-3xl font-bold mt-2">
                    {{ $event->tickets_count ?? 0 }}
                </p>
            </div>

            <!-- REVENUE -->
            <div class="rounded-2xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500 flex items-center gap-2">
                    💰 Revenue
                </p>

                <p class="text-3xl font-bold mt-2">
                    KES {{ $event->revenue ?? 0 }}
                </p>
            </div>

            <!-- STATUS -->
            <div class="rounded-2xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500 flex items-center gap-2">
                    📊 Status
                </p>

                <div class="mt-2">
                    @include('events.partials.status', ['status' => $event->status])
                </div>
            </div>

        </div>

        <!-- MAIN CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="lg:col-span-2 space-y-6">

                <!-- BANNER -->
                @if ($event->banner)
                    <div class="rounded-2xl overflow-hidden border shadow-sm">
                        <img src="{{ asset('storage/' . $event->banner) }}" class="w-full h-72 object-cover">
                    </div>
                @endif

                <!-- DETAILS -->
                <div class="rounded-2xl border bg-white p-6 shadow-sm">

                    <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                        </svg>
                        Event Details
                    </h2>

                    <p class="text-gray-600 mb-6">
                        {{ $event->description ?? 'No description provided.' }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                        <!-- LOCATION -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gray-400 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <div>
                                <p class="text-gray-500">Location</p>
                                <p class="font-medium">{{ $event->location }}</p>
                            </div>
                        </div>

                        <!-- DATE -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gray-400 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="text-gray-500">Date</p>
                                <p class="font-medium">{{ $event->event_date?->format('M d, Y') ?? '—' }}</p>
                            </div>
                        </div>

                        <!-- TIME -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gray-400 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-gray-500">Time</p>
                                <p class="font-medium">{{ $event->event_time ?? '—' }}</p>
                            </div>
                        </div>

                        <!-- PRICE -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gray-400 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4z" />
                            </svg>
                            <div>
                                <p class="text-gray-500">Price</p>
                                <p class="font-medium">
                                    {{ $event->price ? 'KES ' . $event->price : 'Free' }}
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="space-y-4">

                <!-- LIVE ACTIVITY -->
                <div class="rounded-2xl border bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                            ⚡ Live Activity
                        </p>
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Real-time updates coming soon
                    </p>
                </div>

                <!-- ACTIONS -->
                <div class="rounded-2xl border bg-white p-5 shadow-sm space-y-3">

                    <a href="{{ route('events.edit', [$current_team, $event]) }}"
                        class="flex items-center justify-center gap-2 px-4 py-2 bg-black text-white rounded-xl hover:opacity-90">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11 15l-4 1 1-4 7.586-7.586z" />
                        </svg>

                        Edit Event
                    </a>

                    <form method="POST" action="{{ route('events.destroy', [$current_team, $event]) }}"
                        onsubmit="return confirm('Delete this event?')">

                        @csrf
                        @method('DELETE')

                        <button
                            class="w-full flex items-center justify-center gap-2 px-4 py-2 border text-red-600 rounded-xl hover:bg-red-50">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>

                            Delete Event
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <a href="{{ route('events.scanner', [$current_team, $event]) }}"
        class="flex items-center justify-center gap-2 px-4 py-2 bg-green-600 text-white rounded-xl hover:opacity-90">

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2" d="M3 7h4M3 17h4M17 7h4M17 17h4M7 3v4M17 3v4M7 17v4M17 17v4" />
        </svg>

        Scan Tickets
    </a>

    <!-- SHARE SCRIPT -->
    <script>
        function shareEvent() {
            const url = "{{ route('events.view', $event->slug) }}";

            if (navigator.share) {
                navigator.share({
                    title: "{{ $event->title }}",
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url);
                const text = document.getElementById('shareText');
                text.innerText = "Copied!";
                setTimeout(() => text.innerText = "Share", 2000);
            }
        }
    </script>

</x-layouts::app>
