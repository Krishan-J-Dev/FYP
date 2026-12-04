<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Mechanic;
use App\Models\TowService;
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

    // 3. Show Details of a Single Request and Filtered Nearby Providers from Normalized Tables
    public function show(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::with(['driver', 'provider', 'mechanic', 'towService'])->findOrFail($id);

        // Security check: Only Driver or Assigned Provider can view
        if ($serviceRequest->user_id !== Auth::id() && $serviceRequest->provider_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Selected Radius in KM from dropdown (Default: 10 KM)
        $radius = (int) $request->get('radius', 10);
        $latitude = $serviceRequest->latitude;
        $longitude = $serviceRequest->longitude;

        $nearbyProviders = collect();

        if ($latitude && $longitude) {
            if ($serviceRequest->service_type === 'mechanic') {
                $nearbyProviders = Mechanic::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->selectRaw("*, ( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance", [$latitude, $longitude, $latitude])
                    ->having("distance", "<=", $radius)
                    ->orderBy("distance", "asc")
                    ->get();
            } elseif ($serviceRequest->service_type === 'tow_service') {
                $nearbyProviders = TowService::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->selectRaw("*, ( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance", [$latitude, $longitude, $latitude])
                    ->having("distance", "<=", $radius)
                    ->orderBy("distance", "asc")
                    ->get();
            }
        }

        return view('requests.show', compact('serviceRequest', 'nearbyProviders', 'radius'));
    }

    // 4. Hire a specific provider (Mechanic or Tow Service) and send Email
    public function hire(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Security check: Only the owner driver can hire
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($serviceRequest->service_type === 'mechanic') {
            $request->validate([
                'mechanic_id' => 'required|exists:mechanics,mechanic_id',
            ]);

            $mechanic = Mechanic::findOrFail($request->mechanic_id);
            $providerUser = User::findOrFail($mechanic->user_id);

            $serviceRequest->update([
                'provider_id' => $providerUser->user_id,
                'mechanic_id' => $mechanic->mechanic_id,
                'status'      => 'accepted',
            ]);

            $providerName = $mechanic->name;
            $providerEmail = $mechanic->email;

        } else {
            $request->validate([
                'tow_id' => 'required|exists:tow_services,tow_id',
            ]);

            $towService = TowService::findOrFail($request->tow_id);
            $providerUser = User::findOrFail($towService->user_id);

            $serviceRequest->update([
                'provider_id' => $providerUser->user_id,
                'tow_id'      => $towService->tow_id,
                'status'      => 'accepted',
            ]);

            $providerName = $towService->company_name;
            $providerEmail = $towService->email;
        }

        // Send Email to the hired provider
        try {
            Mail::to($providerEmail)->send(new ServiceRequestAssignedMail($serviceRequest));
        } catch (\Exception $e) {
            // Continue even if mail server fails
        }

        return redirect()->route('requests.show', $serviceRequest->request_id)
            ->with('success', 'You have successfully hired ' . $providerName . '! Details sent to their email.');
    }
}