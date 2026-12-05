<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Fix Troubleshoot Guides - BreakdownHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .cat-pill {
            border-radius: 50px;
            padding: 10px 22px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            border: 2px solid #dee2e6;
            color: #333;
            background: #fff;
        }
        .cat-pill:hover, .cat-pill.active {
            background-color: #c81e1e;
            border-color: #c81e1e;
            color: #fff;
        }
        .guide-card {
            border-radius: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .guide-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.1) !important;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <span class="text-danger">BREAKDOWN</span>HELP
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm fw-semibold">
                <i class="bi bi-house-fill me-1"></i> Home
            </a>
            <a href="{{ route('requests.create') }}" class="btn btn-danger btn-sm fw-bold">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Request Help
            </a>
        </div>
    </div>
</nav>

<!-- Header Banner -->
<div class="bg-dark text-white py-4 border-bottom border-danger border-3">
    <div class="container-fluid px-3 px-md-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-1"><i class="bi bi-tools text-danger me-2"></i>Roadside Self-Fix Troubleshoot Guides</h2>
                <p class="text-secondary mb-0">Step-by-step repair notes & video tutorials for minor vehicle breakdowns across 4 major vehicle categories.</p>
            </div>
            <div class="col-lg-5">
                <form action="{{ route('troubleshoot.index') }}" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    <input type="text" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="Search issue (e.g. battery, spark plug, brake)...">
                    <button type="submit" class="btn btn-danger fw-bold px-4">Search</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-3 px-md-4 my-4">

    <!-- 4 Major Vehicle Category Filter Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center">
        <a href="{{ route('troubleshoot.index', ['category' => 'All']) }}" class="cat-pill {{ $selectedCategory === 'All' ? 'active' : '' }}">
            All Vehicles
        </a>
        <a href="{{ route('troubleshoot.index', ['category' => 'Bike']) }}" class="cat-pill {{ $selectedCategory === 'Bike' ? 'active' : '' }}">
            <i class="bi bi-bicycle me-1"></i> Bike
        </a>
        <a href="{{ route('troubleshoot.index', ['category' => 'Three-Wheeler']) }}" class="cat-pill {{ $selectedCategory === 'Three-Wheeler' ? 'active' : '' }}">
            <i class="bi bi-car-front me-1"></i> Three-Wheeler
        </a>
        <a href="{{ route('troubleshoot.index', ['category' => 'Car']) }}" class="cat-pill {{ $selectedCategory === 'Car' ? 'active' : '' }}">
            <i class="bi bi-car-front-fill me-1"></i> Car / Van
        </a>
        <a href="{{ route('troubleshoot.index', ['category' => 'Lorry']) }}" class="cat-pill {{ $selectedCategory === 'Lorry' ? 'active' : '' }}">
            <i class="bi bi-truck me-1"></i> Lorry
        </a>
    </div>

    <!-- Guides Grid -->
    <div class="row g-4">
        @forelse ($guides as $guide)
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100 guide-card">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <span class="badge bg-danger px-3 py-2 fs-6">{{ $guide->vehicle_category }}</span>
                        <span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i>{{ $guide->difficulty }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-2">{{ $guide->title }}</h5>
                        <p class="small text-muted mb-3">
                            <strong><i class="bi bi-exclamation-circle text-warning me-1"></i>Symptoms:</strong> {{ $guide->symptoms }}
                        </p>

                        @if ($guide->tools_needed)
                            <div class="alert alert-secondary py-2 px-3 small mb-3">
                                <strong><i class="bi bi-wrench-adjustable me-1"></i>Tools Needed:</strong> {{ $guide->tools_needed }}
                            </div>
                        @endif

                        <h6 class="fw-bold small text-uppercase text-primary mb-2">Step-by-Step Self-Fix Instructions:</h6>
                        <div class="bg-light p-3 rounded border mb-3 small" style="white-space: pre-line; line-height: 1.65;">{{ $guide->steps }}</div>

                        @if ($guide->video_url)
                            <h6 class="fw-bold small text-uppercase text-danger mb-2">
                                <i class="bi bi-play-circle-fill me-1"></i> Video Tutorial:
                            </h6>
                            <div class="ratio ratio-16x9 rounded overflow-hidden border">
                                <iframe src="{{ $guide->video_url }}" title="{{ $guide->title }}" allowfullscreen></iframe>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                        <small class="text-muted">Still unable to fix on the spot?</small>
                        <a href="{{ route('requests.create') }}" class="btn btn-outline-danger btn-sm fw-bold">
                            Call Nearby Mechanic →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">No troubleshooting guides found matching your filter.</h5>
                <a href="{{ route('troubleshoot.index') }}" class="btn btn-danger btn-sm mt-2">Reset Filter</a>
            </div>
        @endforelse
    </div>

    <div class="card-footer bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="{{ route('chatbot.index', ['guide_id' => $guide->guide_id]) }}" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="bi bi-robot me-1"></i> Ask AI to Verify Steps
        </a>
        <a href="{{ route('requests.create') }}" class="btn btn-outline-danger btn-sm fw-bold">Call Nearby Mechanic →
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>