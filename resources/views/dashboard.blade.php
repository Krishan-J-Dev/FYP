<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BreakdownHelp</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Leaflet.js CSS (For Provider Workshop Map in Step 4) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-light">

<!-- Top Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🚗 BreakdownHelp</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">
                Welcome, <strong>{{ $user->full_name }}</strong>
                <span class="badge bg-secondary text-capitalize ms-1">{{ str_replace('_', ' ', $user->user_type) }}</span>
            </span>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">

    <!-- Success Alert Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Validation Error Alert -->
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ========================================================= -->
    <!-- 1. VEHICLE DRIVER DASHBOARD VIEW                          -->
    <!-- ========================================================= -->
    @if ($user->user_type === 'driver')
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

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">📋 My Breakdown Service Requests</h5>
            </div>
            <div class="card-body">
                @forelse ($requests as $req)
                    <div class="card border mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold text-dark">Request #{{ $req->request_id }}</span>
                                    <span class="badge {{ $req->status === 'completed' ? 'bg-success' : ($req->status === 'accepted' ? 'bg-primary' : 'bg-warning text-dark') }} text-uppercase">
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
                            </div>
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

    <!-- ========================================================= -->
    <!-- 2. MECHANIC & TOW SERVICE DASHBOARD (STEP 4 WILL GO HERE) -->
    <!-- ========================================================= -->
    @elseif ($user->user_type === 'mechanic' || $user->user_type === 'tow_service')
        <div class="alert alert-info">
            Provider Dashboard section ready for Step 4!
        </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>