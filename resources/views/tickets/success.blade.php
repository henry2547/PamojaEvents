<!DOCTYPE html>
<html>

<head>
    <title>Ticket Confirmed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .ticket-card {
            border-radius: 20px;
        }

        .ticket-code {
            letter-spacing: 4px;
            font-weight: 700;
        }

        .qr-box {
            background: #fff;
            display: inline-block;
            padding: 12px;
            border-radius: 12px;
        }

        @media print {

            /* Hide all buttons and links */
            button,
            a {
                display: none !important;
            }

            /* Optional: remove background for clean ticket */
            body {
                background: white !important;
            }

            /* Remove shadow for clean print */
            .card {
                box-shadow: none !important;
                border: none !important;
            }

            /* Ensure spacing is clean */
            .container {
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5 text-center">

        <div class="card shadow-sm border-0 p-4 ticket-card">

            <h2 class="text-success">🎉 Ticket Confirmed</h2>

            <p class="text-muted">Your registration is successful</p>

            <hr>

            <!-- EVENT -->
            <p class="text-muted mb-1">Event</p>
            <h5 class="fw-bold">{{ $ticket->event->title }}</h5>

            <!-- TICKET CODE -->
            <div class="mt-4">
                <p class="text-muted mb-1">Ticket Code</p>
                <div class="display-6 ticket-code text-dark">
                    {{ $ticket->ticket_code }}
                </div>
            </div>

            <!-- QR CODE -->
            <div class="mt-4">
                <p class="text-muted mb-2">Scan for Entry</p>

                <div class="qr-box shadow-sm">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ $ticket->ticket_code }}"
                        width="180" height="180" alt="QR Code" />
                </div>
            </div>

            <button onclick="window.print()" class="btn btn-outline-primary mt-4">
                🖨 Print Ticket
            </button>

            <!-- BUTTON -->
            <a href="{{ route('events.view', $ticket->event->slug) }}" class="btn btn-dark mt-4">
                Back to Event
            </a>

        </div>

    </div>

</body>

</html>
