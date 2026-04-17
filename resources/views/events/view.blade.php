<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $event->title }}</title>

    <meta name="description" content="{{ Str::limit($event->description, 150) }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ Str::limit($event->description, 150) }}">
    <meta property="og:image" content="{{ $event->banner ? asset('storage/' . $event->banner) : '' }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .event-banner {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 16px;
        }

        @media (min-width: 768px) {
            .event-banner {
                height: 340px;
            }
        }

        .card-soft {
            border-radius: 16px;
            border: 1px solid #e9ecef;
        }

        /* Sticky only on desktop */
        @media (min-width: 992px) {
            .sticky-cta {
                position: sticky;
                top: 90px;
            }
        }

        /* Improve tap targets on mobile */
        .btn {
            padding: 12px;
        }
    </style>

</head>

<body>

    <!-- NAV -->
    <nav class="navbar bg-white border-bottom sticky-top">
        <div class="container-fluid container-md">

            <span class="fw-bold">🎟 Event</span>

            <div class="d-flex gap-2">
                <button onclick="shareEvent()" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-share"></i> Share
                </button>

                <a href="{{ route('tickets.checkout', $event->slug) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-ticket-perforated"> </i> Get Ticket
                </a>
            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container py-4 py-md-5">

        <div class="row g-4">

            <!-- LEFT -->
            <div class="col-12 col-lg-8">

                <!-- BANNER -->
                @if ($event->banner)
                    <img src="{{ asset('storage/' . $event->banner) }}" class="event-banner shadow-sm mb-4">
                @endif

                <!-- TITLE -->
                <h1 class="fw-bold fs-3 fs-md-2">
                    {{ $event->title }}
                </h1>

                <p class="text-muted small mb-3">
                    📍 {{ $event->location }}
                </p>

                <!-- META -->
                <div class="row g-3">

                    <div class="col-6 col-md-6">
                        <div class="card card-soft p-3 h-100">
                            <small class="text-muted">Date</small>
                            <div class="fw-semibold">
                                📅 {{ $event->event_date?->format('M d, Y') ?? 'TBA' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="card card-soft p-3 h-100">
                            <small class="text-muted">Time</small>
                            <div class="fw-semibold">
                                ⏰ {{ $event->event_time ?? 'TBA' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card card-soft p-3">
                            <small class="text-muted">Price</small>
                            <div class="fw-bold fs-5">
                                💰 {{ $event->price ? 'KES ' . $event->price : 'Free Entry' }}
                            </div>
                        </div>
                    </div>

                </div>

                <!-- DESCRIPTION -->
                <div class="card card-soft mt-4 p-4">
                    <h5 class="mb-3">About this event</h5>
                    <p class="text-muted mb-0">
                        {{ $event->description }}
                    </p>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-12 col-lg-4">

                <div class="card card-soft p-4 sticky-cta mt-3 mt-lg-0">

                    <small class="text-muted">Status</small>

                    <div class="mb-3">
                        <span class="badge {{ $event->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </div>

                    <a href="{{ route('tickets.checkout', $event->slug) }}"
                        class="btn btn-success w-100 mb-3">
                        <i class="bi bi-ticket-perforated"> </i> Get Ticket
                    </a>

                    <button onclick="shareEvent()" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-share"></i> Share Event
                    </button>

                    <small id="copyMsg" class="text-success d-none mt-2">
                        Link copied!
                    </small>

                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->
    <script>
        function shareEvent() {
            const url = window.location.href;

            if (navigator.share) {
                navigator.share({
                    title: "{{ $event->title }}",
                    text: "Check out this event",
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url);

                const msg = document.getElementById('copyMsg');
                msg.classList.remove('d-none');

                setTimeout(() => {
                    msg.classList.add('d-none');
                }, 2000);
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
