<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request #{{ $serviceRequest->request_id }} Details - BreakdownHelp</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">BreakdownHelp</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Request Details Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">🚨 Breakdown Service Request #{{ $serviceRequest->request_id }}</h5>
                    <span class="badge bg-warning text-dark text-uppercase fs-6">{{ $serviceRequest->status }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Requested By:</strong>
                            <p class="mb-0 text-muted">{{ $serviceRequest->driver->full_name }} (📞 {{ $serviceRequest->driver->phone }})</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Service Required:</strong>
                            <p class="mb-0 text-capitalize text-muted">{{ str_replace('_', ' ', $serviceRequest->service_type) }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Vehicle Details:</strong>
                            <p class="mb-0 text-muted">{{ $serviceRequest->vehicle_type }} - {{ $serviceRequest->vehicle_brand_model }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Cause / Reason of Breakdown:</strong>
                            <p class="mb-0 text-muted">{{ $serviceRequest->issue_type }}</p>
                        </div>
                    </div>

                    @if($serviceRequest->issue_description)
                        <div class="mb-3">
                            <strong>Additional Description:</strong>
                            <p class="mb-0 text-muted">{{ $serviceRequest->issue_description }}</p>
                        </div>
                    @endif

                    <div class="mb-2">
                        <strong>Breakdown Location Coordinates:</strong>
                        <p class="mb-1 text-muted">Latitude: {{ $serviceRequest->latitude }}, Longitude: {{ $serviceRequest->longitude }}</p>
                        <a href="https://www.google.com/maps?q={{ $serviceRequest->latitude }},{{ $serviceRequest->longitude }}" target="_blank" class="btn btn-sm btn-outline-danger">
                            📍 View Breakdown Spot on Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nearby Mechanics / Hired Mechanic Section -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">🛠️ {{ $serviceRequest->provider_id ? 'Assigned Service Provider' : 'Available Nearby Service Providers' }}</h4>
                            <p class="text-muted mb-0">
                                {{ $serviceRequest->provider_id ? 'You have hired this provider for your emergency.' : 'Select and hire a provider near your breakdown location.' }}
                            </p>
                        </div>

                        <!-- Radius Dropdown Selector (Only if no provider hired yet) -->
                        @if(!$serviceRequest->provider_id)
                            <form method="GET" action="{{ route('requests.show', $serviceRequest->request_id) }}" class="d-flex align-items-center mt-2 mt-md-0">
                                <label class="form-label me-2 mb-0 fw-semibold">Radius:</label>
                                <select name="radius" class="form-select form-select-sm w-auto fw-bold text-danger border-danger" onchange="this.form.submit()">
                                    <option value="5" {{ $radius == 5 ? 'selected' : '' }}>Within 5 KM</option>
                                    <option value="10" {{ $radius == 10 ? 'selected' : '' }}>Within 10 KM</option>
                                    <option value="15" {{ $radius == 15 ? 'selected' : '' }}>Within 15 KM</option>
                                    <option value="20" {{ $radius == 20 ? 'selected' : '' }}>Within 20 KM</option>
                                    <option value="25" {{ $radius == 25 ? 'selected' : '' }}>Within 25 KM</option>
                                    <option value="50" {{ $radius == 50 ? 'selected' : '' }}>Within 50 KM</option>
                                </select>
                            </form>
                        @endif
                    </div>

                    <!-- IF PROVIDER IS ALREADY HIRED -->
                    @if($serviceRequest->provider)
                        <div class="card border border-success bg-success-subtle shadow-sm p-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <span class="badge bg-success text-uppercase mb-2">Hired Provider</span>
                                    <h5 class="fw-bold mb-1">{{ $serviceRequest->provider->full_name }}</h5>
                                    <p class="text-muted mb-2">
                                        📞 Phone: <strong>{{ $serviceRequest->provider->phone }}</strong><br>
                                        ✉️ Email: {{ $serviceRequest->provider->email }}
                                    </p>
                                </div>
                                <div>
                                    <a href="tel:{{ $serviceRequest->provider->phone }}" class="btn btn-success fw-bold px-4 py-2">
                                        📞 Call {{ $serviceRequest->provider->full_name }}
                                    </a>
                                </div>
                            </div>
                        </div>

                    <!-- IF NO PROVIDER HIRED YET -->
                    @else
                        @if(count($nearbyMechanics) > 0)
                            <div class="row g-3">
                                @foreach($nearbyMechanics as $mechanic)
                                    <div class="col-md-6">
                                        <div class="card border border-light-subtle shadow-sm h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <h6 class="fw-bold mb-1">{{ $mechanic->full_name }}</h6>
                                                        <span class="badge {{ $mechanic->user_type == 'mechanic' ? 'bg-primary' : 'bg-warning text-dark' }} text-capitalize">
                                                            {{ str_replace('_', ' ', $mechanic->user_type) }}
                                                        </span>
                                                    </div>
                                                    <span class="badge bg-success">
                                                        {{ number_format($mechanic->distance, 1) }} KM away
                                                    </span>
                                                </div>

                                                <!-- Hire Form Button -->
                                                <form action="{{ route('requests.hire', $serviceRequest->request_id) }}" method="POST" class="mt-3">
                                                    @csrf
                                                    <input type="hidden" name="provider_id" value="{{ $mechanic->user_id }}">
                                                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                                                        🤝 Hire {{ $mechanic->full_name }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning text-center py-4 mb-0">
                                <h5>No service providers found within {{ $radius }} KM radius.</h5>
                                <p class="mb-0">Try increasing the search radius using the dropdown menu above.</p>
                            </div>
                        @endif
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>