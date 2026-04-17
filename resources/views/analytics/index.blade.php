<x-layouts::app :title="__('Analytics')">

<div class="flex h-full w-full flex-1 flex-col gap-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Analytics</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Deep insights into events, revenue, and user activity
            </p>
        </div>

        <div class="flex gap-2">
            <select class="rounded-xl border px-3 py-2 text-sm dark:bg-neutral-900 dark:border-neutral-700">
                <option>Last 7 days</option>
                <option>Last 30 days</option>
                <option>This year</option>
            </select>
        </div>
    </div>

    <!-- TOP METRICS -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        @php
            $metrics = [
                ['label' => 'Revenue', 'value' => '$18,240', 'trend' => '+12%'],
                ['label' => 'Tickets Sold', 'value' => '2,134', 'trend' => '+8%'],
                ['label' => 'Active Events', 'value' => '9', 'trend' => '+2'],
                ['label' => 'Conversion Rate', 'value' => '4.6%', 'trend' => '+0.4%'],
            ];
        @endphp

        @foreach ($metrics as $m)
            <div class="rounded-2xl border border-gray-200/60 dark:border-neutral-700/60 bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-5 shadow-sm">
                <p class="text-sm text-gray-500">{{ $m['label'] }}</p>
                <div class="flex items-end justify-between mt-2">
                    <p class="text-2xl font-bold">{{ $m['value'] }}</p>
                    <span class="text-xs text-green-600 font-medium">{{ $m['trend'] }}</span>
                </div>
            </div>
        @endforeach

    </div>

    <!-- CHARTS GRID -->
    <div class="grid gap-4 lg:grid-cols-2">

        <!-- REVENUE TREND -->
        <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-5">
            <h2 class="text-lg font-semibold mb-4">Revenue Trend</h2>
            <div id="revenueChart" class="h-64"></div>
        </div>

        <!-- TICKETS SOLD -->
        <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-5">
            <h2 class="text-lg font-semibold mb-4">Tickets Sold</h2>
            <div id="ticketsChart" class="h-64"></div>
        </div>

        <!-- EVENT PERFORMANCE -->
        <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-5">
            <h2 class="text-lg font-semibold mb-4">Event Performance</h2>
            <div id="eventsChart" class="h-64"></div>
        </div>

        <!-- ACTIVITY TREND -->
        <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-5">
            <h2 class="text-lg font-semibold mb-4">User Activity</h2>
            <div id="activityChart" class="h-64"></div>
        </div>

    </div>

</div>

<!-- APEXCHARTS -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const baseOptions = (color = "#6366f1") => ({
        chart: {
            type: "area",
            height: 260,
            toolbar: { show: false },
            zoom: { enabled: false },
            fontFamily: 'Inter, system-ui, sans-serif'
        },
        dataLabels: { enabled: false },
        stroke: { curve: "smooth", width: 3 },
        colors: [color],
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.35,
                opacityTo: 0.05
            }
        },
        grid: {
            borderColor: "#e5e7eb",
            strokeDashArray: 4
        },
        xaxis: {
            categories: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
            labels: { style: { colors: "#9ca3af" } }
        },
        yaxis: {
            labels: { style: { colors: "#9ca3af" } }
        },
        tooltip: { theme: "light" }
    });

    // REVENUE
    const revenueChart = new ApexCharts(document.querySelector("#revenueChart"), {
        ...baseOptions("#6366f1"),
        series: [{
            name: "Revenue",
            data: [1200, 2100, 1800, 3200, 4000, 3600, 5200]
        }]
    });

    // TICKETS
    const ticketsChart = new ApexCharts(document.querySelector("#ticketsChart"), {
        ...baseOptions("#10b981"),
        series: [{
            name: "Tickets",
            data: [50, 80, 120, 90, 140, 160, 200]
        }]
    });

    // EVENTS
    const eventsChart = new ApexCharts(document.querySelector("#eventsChart"), {
        chart: { type: "bar", height: 260, toolbar: { show: false } },
        series: [{
            name: "Events",
            data: [3, 5, 2, 6, 4, 7, 5]
        }],
        colors: ["#f59e0b"],
        xaxis: {
            categories: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"]
        },
        grid: { borderColor: "#e5e7eb", strokeDashArray: 4 },
        dataLabels: { enabled: false }
    });

    // ACTIVITY
    const activityChart = new ApexCharts(document.querySelector("#activityChart"), {
        ...baseOptions("#ef4444"),
        series: [{
            name: "Active Users",
            data: [300, 420, 380, 500, 650, 700, 820]
        }]
    });

    revenueChart.render();
    ticketsChart.render();
    eventsChart.render();
    activityChart.render();

    // 🔥 fake live updates
    setInterval(() => {

        const randomize = (min, max) =>
            Array.from({ length: 7 }, () =>
                Math.floor(min + Math.random() * (max - min))
            );

        revenueChart.updateSeries([{ data: randomize(1000, 6000) }]);
        ticketsChart.updateSeries([{ data: randomize(50, 220) }]);
        activityChart.updateSeries([{ data: randomize(300, 900) }]);

    }, 6000);

});
</script>

</x-layouts::app>