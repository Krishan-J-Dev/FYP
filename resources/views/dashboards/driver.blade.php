<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard - BreakdownHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-3">
        <a href="{{ route('home') }}" class="btn btn-outline-info btn-sm fw-semibold">🏠 Home</a>
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🚗 BreakdownHelp</a>
        <div class="d-flex align-items-center gap-3">
            
            <span class="text-white small">
                Welcome, <strong>{{ $user->full_name }}</strong>
                <span class="badge bg-danger ms-1">Driver</span>
            </span>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Emergency Call-To-Action Banner -->
    <div class="card border-0 shadow-sm mb-4 bg-danger text-white">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">🚨 Vehicle Breakdown Emergency?</h4>
                <p class="mb-0">Pin your GPS location and connect with the nearest verified Mechanic or Tow Service immediately.</p>
            </div>
            <a href="{{ route('requests.create') }}" class="btn btn-light text-danger fw-bold px-4 py-2 shadow-sm">
                + Request Emergency Help
            </a>
        </div>
    </div>

    <!-- Driver's Service Requests History -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">📋 My Breakdown Service Requests</h5>
        </div>
        <div class="card-body">
            @forelse ($requests as $req)
                <div class="card border mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold text-dark">Request #{{ $req->request_id }}</span>
                                    <span class="badge {{ $req->status === 'completed' ? 'bg-success' : ($req->status === 'accepted' ? 'bg-primary' : ($req->status === 'cancelled' ? 'bg-warning text-dark' : 'bg-warning text-dark')) }} text-uppercase">
                                        {{ $req->status }}
                                    </span>
                                    <span class="badge bg-light text-dark border text-capitalize">
                                        {{ str_replace('_', ' ', $req->service_type) }}
                                    </span>
                                </div>
                                <p class="mb-1 text-muted small">
                                    <strong>Vehicle:</strong> {{ $req->vehicle_type }} ({{ $req->vehicle_brand_model }}) |
                                    <strong>Issue:</strong> {{ $req->issue_type }}
                                </p>
                                @if ($req->provider)
                                    <p class="mb-0 text-success small fw-semibold">
                                        🤝 Assigned Provider: {{ $req->mechanic ? $req->mechanic->name : ($req->towService ? $req->towService->company_name : $req->provider->full_name) }} ({{ $req->provider->phone }})
                                    </p>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('requests.show', $req->request_id) }}" class="btn btn-outline-primary btn-sm fw-semibold">
                                    View Details / Providers →
                                </a>
                                @if ($req->status === 'pending')
                                    <form action="{{ route('requests.cancel', $req->request_id) }}" method="POST" class="mb-0" onsubmit="return confirm('Are you sure you want to cancel this breakdown request?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                                        ❌ Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <!-- REVIEW & RATING SECTION (Visible Only When Status is Completed) -->
                        @if ($req->status === 'completed')
                            <hr class="my-3">
                            @if ($req->review)
                                <!-- Already Reviewed Display -->
                                <div class="bg-light p-3 rounded border">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold small text-dark">Your Rating & Feedback:</span>
                                        <span class="badge bg-warning text-dark">
                                            {{ str_repeat('⭐', $req->review->rating) }} ({{ $req->review->rating }}/5)
                                        </span>
                                    </div>
                                    @if ($req->review->comment)
                                        <p class="mb-0 small text-muted fst-italic">"{{ $req->review->comment }}"</p>
                                    @endif
                                </div>
                            @else
                                <!-- Submit Review Form -->
                                <form action="{{ route('reviews.store', $req->request_id) }}" method="POST" class="bg-warning-subtle p-3 rounded border border-warning">
                                    @csrf
                                    <h6 class="fw-bold mb-2 text-dark">⭐ Rate Your Service Experience</h6>
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-4">
                                            <select name="rating" class="form-select form-select-sm fw-semibold" required>
                                                <option value="">-- Select Star Rating --</option>
                                                <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                                                <option value="4">⭐⭐⭐⭐ (4 - Good)</option>
                                                <option value="3">⭐⭐⭐ (3 - Average)</option>
                                                <option value="2">⭐⭐ (2 - Poor)</option>
                                                <option value="1">⭐ (1 - Very Bad)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write a short comment about the service (optional)...">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold text-dark">
                                                Submit Rating
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        @endif

                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <p class="mb-2">You have not submitted any breakdown requests yet.</p>
                    <a href="{{ route('requests.create') }}" class="btn btn-sm btn-danger">Create Your First Request</a>
                </div>
            @endforelse
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>