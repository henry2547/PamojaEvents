<x-layouts::app :title="__('All Events')">

    @php
        $teamSlug = request()->route('current_team');
    @endphp

    <div class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">All Events</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Manage, track, and analyze all your events
                </p>
            </div>

            <a href="{{ route('events.create', ['current_team' => $teamSlug]) }}"
                class="rounded-xl bg-black text-white dark:bg-white dark:text-black px-4 py-2 text-sm font-medium hover:opacity-90 transition">
                + New Event
            </a>
        </div>

        <!-- FILTER BAR -->
        <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">

            <form method="GET" class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..."
                    class="w-full rounded-xl border px-4 py-2 text-sm dark:bg-neutral-900 dark:border-neutral-700" />


                <div class="flex gap-2">
                    <select name="status"
                        class="rounded-xl border px-3 py-2 text-sm dark:bg-neutral-900 dark:border-neutral-700">
                        <option value="all">All Status</option>
                        <option value="active" @selected(request('status') == 'active')>Active</option>
                        <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                        <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                    </select>

                    <select name="sort"
                        class="rounded-xl border px-3 py-2 text-sm dark:bg-neutral-900 dark:border-neutral-700">
                        <option value="newest" @selected(request('sort') != 'oldest')>Newest</option>
                        <option value="oldest" @selected(request('sort') == 'oldest')>Oldest</option>
                    </select>


                    <button class="px-4 py-2 bg-black text-white rounded-xl text-sm">
                        Apply
                    </button>
            </form>

        </div>

    </div>


    <!-- TABLE -->
    <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur overflow-hidden">

        <table class="w-full text-sm">
            <thead class="text-left border-b dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800/40">
                <tr class="text-gray-500 uppercase text-xs tracking-wide">
                    <th class="p-4">Event</th>
                    <th class="p-4">Location</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($events as $event)
                    <tr onclick="window.location='{{ route('events.show', [$teamSlug, $event]) }}'"
                        class="group border-b dark:border-neutral-800 hover:bg-gray-50 dark:hover:bg-neutral-800/40 transition cursor-pointer">

                        <!-- EVENT -->
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                    <x-heroicon-o-calendar-days class="w-5 h-5" />
                                </div>

                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        {{ $event->title }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        ID: #{{ $event->id }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <!-- LOCATION -->
                        <td class="p-4 text-gray-500">
                            <div class="flex items-center gap-2">
                                <x-heroicon-o-map-pin class="w-4 h-4 text-gray-400" />
                                {{ $event->location ?? '—' }}
                            </div>
                        </td>

                        <!-- DATE -->
                        <td class="p-4 text-gray-500">
                            <div class="flex items-center gap-2">
                                <x-heroicon-o-clock class="w-4 h-4 text-gray-400" />
                                {{ $event->event_date?->format('M d, Y') ?? '—' }}
                            </div>
                        </td>

                        <!-- STATUS -->
                        <td class="p-4">
                            @include('events.partials.status', ['status' => $event->status])
                        </td>

                        <!-- ACTIONS -->
                        <td class="p-4 text-right">
                            <div
                                class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition">

                                <a href="{{ route('events.show', [$teamSlug, $event]) }}"
                                    onclick="event.stopPropagation()"
                                    class="p-2 rounded-lg hover:bg-indigo-50 dark:hover:bg-neutral-800 text-indigo-600"
                                    title="View">
                                    <x-heroicon-o-eye class="w-5 h-5" />
                                </a>

                                <a href="{{ route('events.edit', [$teamSlug, $event]) }}"
                                    onclick="event.stopPropagation()"
                                    class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800 text-gray-500"
                                    title="Edit">
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                </a>

                                {{-- delete  --}}
                                <form method="POST" action="{{ route('events.destroy', [$teamSlug, $event]) }}"
                                    onsubmit="event.stopPropagation(); return confirm('Are you sure you want to delete this event?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-neutral-800 text-red-600"
                                        title="Delete">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                    </button>
                                </form>


                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-500">

                            <div class="flex flex-col items-center gap-3">
                                <x-heroicon-o-calendar class="w-10 h-10 text-gray-300" />

                                <p>No events found.</p>

                                <a href="{{ route('events.create', ['current_team' => $teamSlug]) }}"
                                    class="text-indigo-600 text-sm hover:underline">
                                    Create your first event →
                                </a>
                            </div>

                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>


</x-layouts::app>
