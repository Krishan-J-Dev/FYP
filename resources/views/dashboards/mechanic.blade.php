<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Dashboard - BreakdownHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a href="{{ route('home') }}" class="btn btn-outline-info btn-sm fw-semibold">🏠 Home</a>
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🔧 BreakdownHelp</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">
                Welcome, <strong>{{ $user->full_name }}</strong>
                <span class="badge bg-primary ms-1">Mechanic</span>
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

    @php
        $savedLat = $profile && $profile->latitude ? $profile->latitude : 6.9271;
        $savedLng = $profile && $profile->longitude ? $profile->longitude : 79.8612;
        $savedSpecs = ($profile && $profile->specialization)
            ? array_map('trim', explode(',', $profile->specialization))
            : [];
    @endphp

    @if (!$profile || !$profile->latitude || !$profile->longitude)
        <div class="alert alert-warning border-warning shadow-sm mb-4">
            <strong>⚠️ Action Required:</strong> Your workshop GPS location is not set yet! Drivers will not see you in nearby searches until you pin and save your location below.
        </div>
    @endif

    <div class="row g-4">
        <!-- LEFT: Workshop Location & Specializations -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">🔧 Mechanic Workshop Profile</h5>
                    <span class="badge bg-warning text-dark fs-6">
                        ⭐ {{ number_format($profile->rating ?? 0, 1) }} / 5.0
                    </span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('provider.profile.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="latitude" id="mechanicLat" value="{{ old('latitude', $savedLat) }}">
                        <input type="hidden" name="longitude" id="mechanicLng" value="{{ old('longitude', $savedLng) }}">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Workshop Area / City Name</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Moratuwa, Colombo 03" value="{{ old('location', $profile->location ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold mb-0">Pin Workshop Location</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="detectMechanicGPS()">
                                    📍 Detect Current GPS
                                </button>
                            </div>
                            <div id="mechanicMap" style="height: 250px; border-radius: 8px; border: 1px solid #ced4da;"></div>
                            <small id="mechanicGpsStatus" class="text-muted d-block mt-1">
                                Lat: {{ $savedLat }}, Lng: {{ $savedLng }} (Drag pin or switch to Satellite View)
                            </small>
                        </div>

                        <!-- Multiple Specializations -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Select Your Specializations</label>
                            @php
                                $allSpecs = [
                                    'Engine Repair',
                                    'Auto Electrical',
                                    'Battery & Jumpstart',
                                    'Tire & Puncture Repair',
                                    'Brake & Clutch',
                                    'AC & Cooling System',
                                    'Hybrid / EV Diagnostics'
                                ];
                            @endphp
                            <div class="row g-2">
                                @foreach ($allSpecs as $spec)
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="specialization[]" value="{{ $spec }}" id="spec_{{ $loop->index }}"
                                                {{ in_array($spec, $savedSpecs) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="spec_{{ $loop->index }}">
                                                {{ $spec }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            💾 Save Workshop Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT: Assigned Repair Jobs -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">🚨 Assigned Repair Requests</h5>
                    <span class="badge bg-primary">{{ count($assignedRequests) }} Total</span>
                </div>
                <div class="card-body">
                    @forelse ($assignedRequests as $job)
                        <div class="card border {{ $job->status === 'completed' ? 'border-success bg-light' : 'border-primary' }} mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            Request #{{ $job->request_id }} — {{ $job->vehicle_type }} ({{ $job->vehicle_brand_model }})
                                        </h6>
                                        <span class="badge {{ $job->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }} text-uppercase">
                                            {{ $job->status }}
                                        </span>
                                    </div>
                                    <small class="text-muted">{{ $job->created_at->diffForHumans() }}</small>
                                </div>

                                <p class="mb-1 small"><strong>Problem:</strong> {{ $job->issue_type }}</p>
                                @if ($job->issue_description)
                                    <p class="mb-1 small text-muted"><strong>Note:</strong> {{ $job->issue_description }}</p>
                                @endif
                                <p class="mb-2 small">
                                    <strong>Driver:</strong> {{ $job->driver->full_name }} |
                                    <strong>Phone:</strong> <a href="tel:{{ $job->driver->phone }}" class="fw-bold text-decoration-none">{{ $job->driver->phone }}</a>
                                </p>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $job->latitude }},{{ $job->longitude }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
                                        🧭 Navigate to Driver (Google Maps)
                                    </a>

                                    @if ($job->status !== 'completed')
                                        <form action="{{ route('requests.complete', $job->request_id) }}" method="POST" class="mb-0">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm fw-bold">
                                                ✅ Mark as Completed
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <!-- Customer Review Display -->
                                @if ($job->review)
                                    <div class="mt-3 p-2 bg-white rounded border">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="small fw-bold text-dark">Driver Rating:</span>
                                            <span class="badge bg-warning text-dark">{{ str_repeat('⭐', $job->review->rating) }} ({{ $job->review->rating }}/5)</span>
                                        </div>
                                        @if ($job->review->comment)
                                            <p class="mb-0 small text-muted mt-1 fst-italic">"{{ $job->review->comment }}"</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <p class="mb-1 fw-semibold">No repair jobs assigned to you yet.</p>
                            <small>Save your workshop location on the left so nearby drivers can find and hire you.</small>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let mechanicMap, mechanicMarker;

    document.addEventListener("DOMContentLoaded", function () {
        const latInput = document.getElementById("mechanicLat");
        const lngInput = document.getElementById("mechanicLng");
        const statusText = document.getElementById("mechanicGpsStatus");

        const initialLat = parseFloat(latInput.value) || 6.9271;
        const initialLng = parseFloat(lngInput.value) || 79.8612;

        const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        });

        const satelliteLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '© Google Maps'
        });

        mechanicMap = L.map('mechanicMap', {
            center: [initialLat, initialLng],
            zoom: 15,
            layers: [streetLayer]
        });

        L.control.layers({
            "Street Map": streetLayer,
            "Satellite View": satelliteLayer
        }).addTo(mechanicMap);

        mechanicMarker = L.marker([initialLat, initialLng], { draggable: true }).addTo(mechanicMap);

        function updateCoords(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
            mechanicMarker.setLatLng([lat, lng]);
            mechanicMap.panTo([lat, lng]);
            statusText.textContent = `Selected Coordinates: ${lat.toFixed(5)}, ${lng.toFixed(5)} (Click Save to apply)`;
        }

        mechanicMarker.on('dragend', function () {
            const pos = mechanicMarker.getLatLng();
            updateCoords(pos.lat, pos.lng);
        });

        mechanicMap.on('click', function (e) {
            updateCoords(e.latlng.lat, e.latlng.lng);
        });
    });

    function detectMechanicGPS() {
        const statusText = document.getElementById("mechanicGpsStatus");
        if ("geolocation" in navigator) {
            statusText.textContent = "Detecting current GPS...";
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    document.getElementById("mechanicLat").value = lat.toFixed(7);
                    document.getElementById("mechanicLng").value = lng.toFixed(7);
                    mechanicMarker.setLatLng([lat, lng]);
                    mechanicMap.setView([lat, lng], 16);
                    statusText.textContent = `GPS Detected: ${lat.toFixed(5)}, ${lng.toFixed(5)} (Click Save to apply)`;
                },
                function () {
                    statusText.textContent = "GPS unavailable. Please drag the marker or click on the map.";
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    }
</script>
</body>
</html>