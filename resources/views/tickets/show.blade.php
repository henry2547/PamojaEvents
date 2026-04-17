<!DOCTYPE html>
<html>
<head>
    <title>Checkout - {{ $event->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-1">Checkout</h3>
                    <p class="text-muted">{{ $event->title }}</p>

                    <hr>

                    <form method="POST" action="{{ route('tickets.store', $event->slug) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone (optional)</label>
                            <input type="text" name="phone" class="form-control">
                        </div>

                        <div class="alert alert-secondary">
                            <strong>Price:</strong>
                            {{ $event->price ? 'KES '.$event->price : 'Free' }}
                        </div>

                        <button class="btn btn-dark w-100">
                            Complete Registration
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>