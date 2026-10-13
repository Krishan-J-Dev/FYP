<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Mail\ServiceRequestAssignedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ServiceRequestController extends Controller
{
    // 1. Show Service Request Form
    public function create()
    {
        return view('requests.create');
    }

    // 2. Store Service Request in Database
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type'        => 'required|string|max:50',
            'vehicle_brand_model' => 'required|string|max:100',
            'service_type'        => 'required|in:mechanic,tow_service',
            'issue_type'          => 'required|string|max:100',
            'issue_description'   => 'nullable|string|max:1000',
            'latitude'            => 'required|numeric',
            'longitude'           => 'required|numeric',
            'location_address'    => 'nullable|string|max:255',
        ], [
            'vehicle_type.required'        => 'Please select a vehicle type.',
            'vehicle_brand_model.required' => 'Please enter your vehicle brand and model.',
            'service_type.required'        => 'Please select a service type.',
            'issue_type.required'          => 'Please select or describe the main issue.',
            'latitude.required'            => 'Unable to capture your location. Please enable GPS/location services.',
            'longitude.required'           => 'Unable to capture your location. Please enable GPS/location services.',
        ]);

        $serviceRequest = ServiceRequest::create([
            'user_id'             => Auth::id(),
            'vehicle_type'        => $request->vehicle_type,
            'vehicle_brand_model' => $request->vehicle_brand_model,
            'service_type'        => $request->service_type,
            'issue_type'          => $request->issue_type,
            'issue_description'   => $request->issue_description,
            'latitude'            => $request->latitude,
            'longitude'           => $request->longitude,
            'location_address'    => $request->location_address,
            'status'              => 'pending',
        ]);

        return redirect()->route('requests.show', $serviceRequest->request_id)
            ->with('success', 'Breakdown service request submitted successfully! Searching for nearby service providers.');
    }

    // 3. Show Details of a Single Request and Filtered Nearby Providers
    public function show(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::with(['driver', 'provider'])->findOrFail($id);

        // Security check
        if ($serviceRequest->user_id !== Auth::id() && $serviceRequest->provider_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Selected Radius in KM from dropdown (Default: 10 KM)
        $radius = (int) $request->get('radius', 10);

        $latitude = $serviceRequest->latitude;
        $longitude = $serviceRequest->longitude;

        $nearbyMechanics = [];

        if ($latitude && $longitude) {
            // Filter users strictly by the requested service_type (mechanic OR tow_service)
            $nearbyMechanics = User::where('user_type', $serviceRequest->service_type)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->selectRaw("*, ( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance", [$latitude, $longitude, $latitude])
                ->having("distance", "<=", $radius)
                ->orderBy("distance", "asc")
                ->get();
        }

        return view('requests.show', compact('serviceRequest', 'nearbyMechanics', 'radius'));
    }

    // 4. Hire a specific provider and send Email
    public function hire(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Security check: Only the owner driver can hire
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'provider_id' => 'required|exists:users,user_id',
        ]);

        $provider = User::findOrFail($request->provider_id);

        // Assign Provider and update status
        $serviceRequest->update([
            'provider_id' => $provider->user_id,
            'status'      => 'accepted',
        ]);

        // Send Email to the hired mechanic
        try {
            Mail::to($provider->email)->send(new ServiceRequestAssignedMail($serviceRequest));
        } catch (\Exception $e) {
            // Continue even if local mail server is not configured
        }

        return redirect()->route('requests.show', $serviceRequest->request_id)
            ->with('success', 'You have successfully hired ' . $provider->full_name . '! Details sent to their email.');
    }
}