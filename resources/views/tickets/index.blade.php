<x-layouts::app>
    <div class="container mx-auto px-4 py-6">



        {{-- Header --}}


        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

            <div>
                <h1 class="text-2xl font-bold">All Tickets</h1>
                <p class="text-gray-500 text-sm">
                    Total Tickets: {{ $tickets->total() }}
                </p>
            </div>

            {{-- SEARCH + SORT --}}
            <form method="GET" class="flex flex-col md:flex-row gap-2">

                {{-- SEARCH --}}
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search name, email, code..." class="border rounded-lg px-3 py-2 text-sm">

                {{-- SORT --}}
                <select name="sort" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                    <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Status</option>
                </select>

                <button class="bg-black text-white px-4 py-2 rounded-lg text-sm">
                    Filter
                </button>
            </form>

            <a href="{{ route('events.create') }}" class="bg-gray-200 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">
                ← Create new Event
            </a>

        </div>

        {{-- Table --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100 text-left text-sm">
                    <tr>
                        <th class="p-3">#</th>
                        <th class="p-3">Name</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Code</th>
                        <th class="p-3">Date</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm">
                    @forelse($tickets as $ticket)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration }}</td>
                            <td class="p-3">{{ $ticket->name }}</td>
                            <td class="p-3">{{ $ticket->email }}</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-1 rounded text-xs
                                @if ($ticket->status === 'paid') bg-green-100 text-green-700
                                @elseif($ticket->status === 'pending') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-600 @endif">
                                    {{ ucfirst($ticket->status) }}
                                </span>
                            </td>
                            <td class="p-3 font-mono text-xs">
                                {{ $ticket->ticket_code }}
                            </td>
                            <td class="p-3 text-gray-500">
                                {{ $ticket->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="p-3 text-center">
                                <a href="{{ route('tickets.view', $ticket->ticket_code) }}"
                                    class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800">

                                    {{-- Eye Icon (Heroicon) --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                                        c4.477 0 8.268 2.943 9.542 7
                                        -1.274 4.057-5.065 7-9.542 7
                                        -4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>

                                    <span class="text-sm">View</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">
                                No tickets found for this event.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</x-layouts::app>
