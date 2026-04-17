<x-layouts::app>
    <div class="max-w-4xl mx-auto px-4 py-10">

        {{-- Header --}}
        <div class="flex items-start justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Ticket Details
                </h1>
                <p class="text-gray-500 mt-1">
                    View full ticket information and status
                </p>
            </div>

            <a href="{{ url()->previous() }}"
               class="inline-flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-xl shadow-sm hover:shadow-md transition">
                ← Back
            </a>
        </div>

        {{-- Main Card --}}
        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden">

            {{-- Top bar --}}
            <div class="flex items-center justify-between px-6 py-4 border-b bg-gray-50">
                <div class="text-sm text-gray-500">
                    Ticket Code:
                    <span class="font-mono text-gray-800 font-semibold">
                        {{ $ticket->ticket_code }}
                    </span>
                </div>

                <span class="px-3 py-1 text-xs rounded-full font-medium
                    @if($ticket->status === 'paid')
                        bg-green-100 text-green-700
                    @elseif($ticket->status === 'pending')
                        bg-yellow-100 text-yellow-700
                    @else
                        bg-gray-100 text-gray-600
                    @endif">
                    {{ ucfirst($ticket->status) }}
                </span>
            </div>

            {{-- Content --}}
            <div class="grid md:grid-cols-2 gap-6 p-6">

                {{-- Event --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Event
                    </h2>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $ticket->event->title ?? 'N/A' }}
                    </p>
                </div>

                {{-- Amount --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Amount
                    </h2>
                    <p class="text-lg font-semibold text-gray-900">
                        KES {{ number_format($ticket->amount) }}
                    </p>
                </div>

                {{-- Name --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Name
                    </h2>
                    <p class="text-gray-900 font-medium">
                        {{ $ticket->name }}
                    </p>
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Email
                    </h2>
                    <p class="text-gray-900">
                        {{ $ticket->email }}
                    </p>
                </div>

                {{-- Phone --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Phone
                    </h2>
                    <p class="text-gray-900">
                        {{ $ticket->phone ?? '-' }}
                    </p>
                </div>

                {{-- Created --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase">
                        Created
                    </h2>
                    <p class="text-gray-900">
                        {{ $ticket->created_at->format('d M Y • H:i') }}
                    </p>
                </div>
            </div>

            {{-- QR Section --}}
            <div class="border-t bg-gray-50 p-6 flex flex-col md:flex-row items-center justify-between gap-6">

                <div>
                    <h3 class="font-semibold text-gray-900 mb-1">
                        Scan Ticket
                    </h3>
                    <p class="text-sm text-gray-500">
                        Use this QR code for event check-in
                    </p>
                </div>

                <img
                    class="w-28 h-28 rounded-lg border bg-white p-2"
                    src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $ticket->ticket_code }}"
                    alt="QR Code"
                />
            </div>

        </div>

        {{-- Actions --}}
        <div class="mt-6 flex flex-wrap gap-3">

            <button onclick="window.print()"
                class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 shadow-sm transition">
                🖨 Print Ticket
            </button>

            <a href="{{ route('tickets.index', ['current_team' => request()->route('current_team')]) }}"
               class="inline-flex items-center gap-2 bg-white border border-gray-200 px-5 py-2.5 rounded-xl hover:shadow-sm transition">
                View All Tickets
            </a>

        </div>

    </div>
</x-layouts::app>