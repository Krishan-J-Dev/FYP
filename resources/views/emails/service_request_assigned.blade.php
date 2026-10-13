<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .card { background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { background: #dc3545; color: #ffffff; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color: #dc3545;">🚨 Emergency Roadside Assistance Request</h2>
        <p>Hello,</p>
        <p>A new breakdown job has been assigned to you. Here are the details:</p>
        
        <hr>
        <p><strong>Customer Name:</strong> {{ $serviceRequest->driver->full_name }}</p>
        <p><strong>Customer Phone:</strong> {{ $serviceRequest->driver->phone }}</p>
        <p><strong>Vehicle:</strong> {{ $serviceRequest->vehicle_type }} - {{ $serviceRequest->vehicle_brand_model }}</p>
        <p><strong>Issue:</strong> {{ $serviceRequest->issue_type }}</p>
        <p><strong>Description:</strong> {{ $serviceRequest->issue_description ?? 'N/A' }}</p>
        <p><strong>Landmark/Address:</strong> {{ $serviceRequest->location_address ?? 'N/A' }}</p>
        <hr>

        <p>
            <a href="https://www.google.com/maps?q={{ $serviceRequest->latitude }},{{ $serviceRequest->longitude }}" class="btn">
                📍 Open Location on Google Maps
            </a>
        </p>

        <p>Please contact the customer as soon as possible!</p>
    </div>
</body>
</html>