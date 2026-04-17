<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout - {{ $event->title }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f6f7fb, #eef1f7);
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
        }

        .event-title {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .price-pill {
            background: #111;
            color: #fff;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
        }

        .btn-modern {
            background: linear-gradient(135deg, #111, #333);
            border: none;
            padding: 14px;
            font-weight: 600;
            border-radius: 14px;
            transition: 0.2s;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            background: #000;
        }

        .hero-banner {
            border-radius: 18px;
            height: 180px;
            object-fit: cover;
        }

        .floating-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
        }

        .fade-in {
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="container py-5 fade-in">

    <div class="row g-4 justify-content-center">

        <!-- FORM -->
        <div class="col-12 col-lg-6">

            <div class="glass-card shadow-sm p-4 p-md-5">

                <h2 class="event-title mb-1">Complete Your Registration</h2>
                <p class="text-muted mb-4">
                    Secure your spot for this event
                </p>

                <!-- PRICE -->
                <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3 bg-light">
                    <span class="text-muted">Event Price</span>
                    <span class="price-pill">
                        {{ $event->price ? 'KES '.$event->price : 'FREE' }}
                    </span>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('tickets.store', $event->slug) }}">
                    @csrf

                    <!-- NAME -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-3"
                               placeholder="John Doe" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-3"
                               placeholder="you@example.com" required>
                    </div>

                    <!-- PHONE -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control form-control-lg rounded-3"
                               placeholder="+2547XXXXXXXX">
                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="btn btn-success btn-lg w-100 text-white">
                        🎟 Get My Ticket Now
                    </button>

                    <p class="text-center text-muted small mt-3">
                        Instant confirmation • Secure booking
                    </p>
                </form>

            </div>
        </div>

        <!-- EVENT PREVIEW -->
        <div class="col-12 col-lg-4">

            <div class="glass-card shadow-sm overflow-hidden position-sticky" style="top: 90px;">

                @if($event->banner)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $event->banner) }}"
                             class="w-100 hero-banner">

                        <div class="floating-badge">
                            Live Event
                        </div>
                    </div>
                @endif

                <div class="p-4">

                    <h4 class="fw-bold mb-1">{{ $event->title }}</h4>

                    <p class="text-muted mb-3">
                        📍 {{ $event->location }}
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Date</span>
                        <strong>{{ $event->event_date?->format('M d, Y') ?? 'TBA' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Time</span>
                        <strong>{{ $event->event_time ?? 'TBA' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                        <span class="text-muted">Total</span>
                        <h5 class="mb-0 fw-bold">
                            {{ $event->price ? 'KES '.$event->price : 'Free' }}
                        </h5>
                    </div>

                </div>

                {{-- back event view button --}}
                <div class="p-4 border-top">
                    <a href="{{ route('events.view', $event->slug) }}" class="btn btn-light w-100 rounded-3">
                        ← Back to Event Details
                    </a>    
                </div>
                

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>