<x-layouts::app :title="__('Dashboard')">

<div class="flex flex-col gap-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <p class="text-sm text-gray-500">All data from your database</p>
        </div>

        <a href="{{ route('events.create', ['current_team' => $current_team]) }}"
           class="rounded-xl bg-black text-white px-4 py-2 text-sm">
            + New Event
        </a>
    </div>

    <!-- STATS (REAL DB VALUES) -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="p-5 border rounded-2xl bg-white/70">
            <p class="text-sm text-gray-500">Total Events</p>
            <p class="text-2xl font-bold">{{ $totalEvents }}</p>
        </div>

        <div class="p-5 border rounded-2xl bg-white/70">
            <p class="text-sm text-gray-500">Active Events</p>
            <p class="text-2xl font-bold text-green-600">{{ $activeEvents }}</p>
        </div>

        <div class="p-5 border rounded-2xl bg-white/70">
            <p class="text-sm text-gray-500">Draft Events</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $draftEvents }}</p>
        </div>

        <div class="p-5 border rounded-2xl bg-white/70">
            <p class="text-sm text-gray-500">Revenue</p>
            <p class="text-2xl font-bold text-purple-600">
                ${{ number_format($revenue, 2) }}
            </p>
        </div>

    </div>

    <!-- MAIN GRID -->
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- EVENTS LIST -->
        <div class="lg:col-span-2 border rounded-2xl p-5 bg-white/70">

            <div class="flex justify-between mb-4">
                <h2 class="font-semibold">Recent Events</h2>
                <span class="text-xs text-gray-500">From database</span>
            </div>

            <div class="space-y-3">

                @forelse ($events as $event)

                    @php
                        $statusClass = match($event->status) {
                            'active' => 'bg-green-100 text-green-700',
                            'draft' => 'bg-yellow-100 text-yellow-700',
                            'completed' => 'bg-gray-200 text-gray-700',
                            default => 'bg-gray-100 text-gray-600'
                        };
                    @endphp

                    <div class="flex justify-between items-center p-3 rounded-xl hover:bg-gray-50">

                        <div>
                            <p class="font-medium">{{ $event->title }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $event->location }} •
                                {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                            </p>
                        </div>

                        <span class="text-xs px-2 py-1 rounded-full {{ $statusClass }}">
                            {{ ucfirst($event->status) }}
                        </span>

                    </div>

                @empty
                    <p class="text-sm text-gray-500">No events found in database.</p>
                @endforelse

            </div>
        </div>

        <!-- ANALYTICS -->
        <div class="border rounded-2xl p-5 bg-white/70">

            <h2 class="font-semibold mb-4">Revenue Trend</h2>

            <div id="chart"></div>

        </div>

    </div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const chart = new ApexCharts(document.querySelector("#chart"), {
        series: [{
            name: "Revenue",
            data: @json(
                $events->pluck('price')->values()
            )
        }],
        chart: {
            type: "area",
            height: 250,
            toolbar: { show: false }
        },
        stroke: { curve: "smooth" },
        colors: ["#6366f1"],
        xaxis: {
            categories: @json(
                $events->pluck('title')->values()
            )
        }
    });

    chart.render();

});
</script>

</x-layouts::app>