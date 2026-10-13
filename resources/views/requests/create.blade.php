<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Service - BreakdownHelp</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet.js Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">BreakdownHelp</a>
        <span class="text-white">Logged in as: {{ Auth::user()->full_name }}</span>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-2 text-danger">🚨 Request Roadside Assistance</h3>
                    <p class="text-muted mb-4">Fill in the breakdown details. Use the map layer button on top-right to switch between Street and Satellite view.</p>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <span class="fw-bold">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Location Status Alert -->
                    <div id="locationAlert" class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        <span id="locationText">Detecting your current GPS location... Please allow location access.</span>
                    </div>

                    <form action="{{ route('requests.store') }}" method="POST">
                        @csrf

                        <!-- Hidden GPS Fields -->
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                        <!-- Interactive Leaflet Map with Satellite View -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold mb-0">Breakdown Location Map</label>
                                <small class="text-muted">Toggle layer icon (top-right) for Satellite View</small>
                            </div>
                            <div id="map" style="height: 350px; border-radius: 8px; border: 2px solid #dee2e6;"></div>
                            <small class="text-muted mt-1 d-block">Drag the red marker or click anywhere on the map to set your exact position.</small>
                        </div>

                        <!-- Vehicle Details -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Vehicle Type</label>
                                <select name="vehicle_type" class="form-select" required>
                                    <option value="" disabled selected>Select vehicle type</option>
                                    <option value="Car" {{ old('vehicle_type') == 'Car' ? 'selected' : '' }}>Car</option>
                                    <option value="Bike" {{ old('vehicle_type') == 'Bike' ? 'selected' : '' }}>Motorcycle / Bike</option>
                                    <option value="Three Wheeler" {{ old('vehicle_type') == 'Three Wheeler' ? 'selected' : '' }}>Three Wheeler (Tuk Tuk)</option>
                                    <option value="Van" {{ old('vehicle_type') == 'Van' ? 'selected' : '' }}>Van</option>
                                    <option value="Lorry/Truck" {{ old('vehicle_type') == 'Lorry/Truck' ? 'selected' : '' }}>Lorry / Truck</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Vehicle Brand & Model</label>
                                <input type="text" name="vehicle_brand_model" class="form-control" placeholder="e.g. Toyota Corolla / Honda Jade" value="{{ old('vehicle_brand_model') }}" required>
                            </div>
                        </div>

                        <!-- Assistance Type -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Service Type Required</label>
                                <select name="service_type" class="form-select" required>
                                    <option value="mechanic" {{ old('service_type') == 'mechanic' ? 'selected' : '' }}>On-Site Mechanic Repair</option>
                                    <option value="tow_service" {{ old('service_type') == 'tow_service' ? 'selected' : '' }}>Towing Truck Service</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Primary Issue Type</label>
                                <select name="issue_type" class="form-select" required>
                                    <option value="" disabled selected>Select primary issue</option>
                                    <option value="Engine Breakdown" {{ old('issue_type') == 'Engine Breakdown' ? 'selected' : '' }}>Engine Breakdown / Won't Start</option>
                                    <option value="Flat Tire" {{ old('issue_type') == 'Flat Tire' ? 'selected' : '' }}>Flat Tire</option>
                                    <option value="Dead Battery" {{ old('issue_type') == 'Dead Battery' ? 'selected' : '' }}>Dead Battery / Jumpstart</option>
                                    <option value="Overheating" {{ old('issue_type') == 'Overheating' ? 'selected' : '' }}>Engine Overheating</option>
                                    <option value="Fuel Empty" {{ old('issue_type') == 'Fuel Empty' ? 'selected' : '' }}>Out of Fuel</option>
                                    <option value="Accident / Tow Required" {{ old('issue_type') == 'Accident / Tow Required' ? 'selected' : '' }}>Accident Recovery</option>
                                    <option value="Other" {{ old('issue_type') == 'Other' ? 'selected' : '' }}>Other Problem</option>
                                </select>
                            </div>
                        </div>

                        <!-- Issue Description -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Additional Description (Optional)</label>
                            <textarea name="issue_description" class="form-control" rows="3" placeholder="Describe any specific details or symptoms...">{{ old('issue_description') }}</textarea>
                        </div>

                        <!-- Manual Landmark/Address -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nearest Landmark / Address (Optional)</label>
                            <input type="text" name="location_address" class="form-control" placeholder="e.g. Near Galle Road Clock Tower, Colombo 03" value="{{ old('location_address') }}">
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-danger w-100 py-2 fw-bold" disabled>
                            Submit Service Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet.js Map JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const locationAlert = document.getElementById("locationAlert");
        const locationText = document.getElementById("locationText");
        const latInput = document.getElementById("latitude");
        const lngInput = document.getElementById("longitude");
        const submitBtn = document.getElementById("submitBtn");

        // Default map center (Sri Lanka - Colombo)
        let defaultLat = 6.9271;
        let defaultLng = 79.8612;

        // 1. Street View Layer (OpenStreetMap)
        const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        });

        // 2. Google Hybrid/Satellite Layer (Satellite imagery + Street names)
        const satelliteLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '© Google Maps'
        });

        // Base Maps Control Object
        const baseMaps = {
            "Street Map": streetLayer,
            "Satellite View": satelliteLayer
        };

        // Initialize Leaflet Map with Default Street View
        const map = L.map('map', {
            center: [defaultLat, defaultLng],
            zoom: 13,
            layers: [streetLayer]
        });

        // Add Layer Control Switcher on Top Right
        L.control.layers(baseMaps).addTo(map);

        // Draggable Marker
        let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        // Function to update coordinates
        function updateCoordinates(lat, lng) {
            latInput.value = lat;
            lngInput.value = lng;
            marker.setLatLng([lat, lng]);
            map.panTo([lat, lng]);
            submitBtn.disabled = false;
        }

        // Marker Drag Event
        marker.on('dragend', function (e) {
            const position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
            locationAlert.className = "alert alert-info d-flex align-items-center mb-3";
            locationText.textContent = `Location manually adjusted! (Lat: ${position.lat.toFixed(5)}, Lng: ${position.lng.toFixed(5)})`;
        });

        // Map Click Event
        map.on('click', function (e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            locationAlert.className = "alert alert-info d-flex align-items-center mb-3";
            locationText.textContent = `Location updated from map click! (Lat: ${e.latlng.lat.toFixed(5)}, Lng: ${e.latlng.lng.toFixed(5)})`;
        });

        // Browser HTML5 Geolocation
        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    updateCoordinates(lat, lng);
                    map.setZoom(16);

                    locationAlert.className = "alert alert-success d-flex align-items-center mb-3";
                    locationText.textContent = `Auto location detected! (Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}). Drag marker or switch to Satellite View if needed.`;
                },
                function (error) {
                    locationAlert.className = "alert alert-warning d-flex align-items-center mb-3";
                    locationText.textContent = "Auto GPS unavailable. Please click or switch to Satellite view to select breakdown location.";
                    submitBtn.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        } else {
            locationAlert.className = "alert alert-warning d-flex align-items-center mb-3";
            locationText.textContent = "Geolocation unsupported. Please click on the map to set location.";
            submitBtn.disabled = false;
        }
    });
</script>

</body>
</html>