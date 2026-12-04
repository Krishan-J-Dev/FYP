<?php

namespace App\Http\Controllers;
use App\Models\Mechanic;
use App\Models\TowService;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Review;
use App\Models\TroubleshootGuide;

class DashboardController extends Controller
{
    // 1. Direct Each Role to its Own Dedicated View inside resources/views/dashboards/
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'admin') {
            $stats = [
                'total_users'     => User::count(),
                'total_drivers'   => User::where('user_type', 'driver')->count(),
                'total_mechanics' => Mechanic::count(),
                'total_tow'       => TowService::count(),
                'total_requests'  => ServiceRequest::count(),
                'completed_jobs'  => ServiceRequest::where('status', 'completed')->count(),
                'pending_jobs'    => ServiceRequest::where('status', 'pending')->count(),
            ];

            $mechanics   = Mechanic::with('user')->orderBy('created_at', 'desc')->get();
            $towServices = TowService::with('user')->orderBy('created_at', 'desc')->get();
            $allRequests = ServiceRequest::with(['driver', 'provider', 'mechanic', 'towService'])->orderBy('created_at', 'desc')->get();
            $allUsers    = User::orderBy('created_at', 'desc')->get();
            $allReviews  = Review::with(['reviewer', 'serviceRequest'])->orderBy('created_at', 'desc')->get();
            $allGuides = TroubleshootGuide::orderBy('vehicle_category')->orderBy('created_at', 'desc')->get();

            return view('dashboards.admin', compact('user', 'stats', 'mechanics', 'towServices', 'allRequests', 'allUsers', 'allReviews', 'allGuides')
            );
        }

        if ($user->user_type === 'driver') {
            $requests = ServiceRequest::with(['provider', 'mechanic', 'towService', 'review'])
                ->where('user_id', $user->user_id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('dashboards.driver', compact('user', 'requests'));
        }

        if ($user->user_type === 'mechanic') {
            $profile = Mechanic::where('user_id', $user->user_id)->first();
            $assignedRequests = ServiceRequest::with('driver', 'review')
                ->where('provider_id', $user->user_id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('dashboards.mechanic', compact('user', 'profile', 'assignedRequests'));
        }

        if ($user->user_type === 'tow_service') {
            $profile = TowService::where('user_id', $user->user_id)->first();
            $assignedRequests = ServiceRequest::with('driver', 'review')
                ->where('provider_id', $user->user_id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('dashboards.tow_service', compact('user', 'profile', 'assignedRequests'));
        }

        abort(403, 'Invalid user role.');
    }

    // 2. Update Mechanic or Tow Service Profile, Location & Specializations
    public function updateProviderProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'location'         => 'required|string|max:255',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'specialization'   => 'nullable|array',
            'specialization.*' => 'string|max:100',
        ], [
            'location.required'  => 'Please enter your workshop city or service area.',
            'latitude.required'  => 'Please select your exact location on the map.',
            'longitude.required' => 'Please select your exact location on the map.',
        ]);

        if ($user->user_type === 'mechanic') {
            $mechanic = Mechanic::where('user_id', $user->user_id)->firstOrFail();
            $mechanic->update([
                'location'       => $request->location,
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,
                'specialization' => $request->has('specialization') ? implode(', ', $request->specialization) : 'General Mechanic',
            ]);
        } elseif ($user->user_type === 'tow_service') {
            $towService = TowService::where('user_id', $user->user_id)->firstOrFail();
            $towService->update([
                'location'  => $request->location,
                'latitude'  => $request->latitude,
                'longitude' => $request->longitude,
            ]);
        }

        return back()->with('success', 'Workshop profile & live location updated successfully!');
    }

    // 3. Mark an Assigned Service Request as Completed
    public function completeRequest($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Security Check: Ensure only the assigned provider can complete this job
        if ($serviceRequest->provider_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $serviceRequest->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Service request #' . $serviceRequest->request_id . ' marked as completed!');
    }

    // 4. Driver Cancel a Pending Service Request
    public function cancelRequest($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Security Check: Ensure only the owner driver can cancel
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Business Rule: Can only cancel if still pending
        if ($serviceRequest->status !== 'pending') {
            return back()->withErrors(['cancel' => 'Only pending requests can be cancelled.']);
        }

        $serviceRequest->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Service request #' . $serviceRequest->request_id . ' has been cancelled.');
    }

    private function authorizeAdmin()
    {
        if (Auth::user()->user_type !== 'admin') {
            abort(403, 'Admin access only.');
        }
    }

    // 5. Admin: Toggle Mechanic Verification Status
    public function toggleMechanicVerify($id)
    {
        $this->authorizeAdmin();
        $mechanic = Mechanic::findOrFail($id);
        $mechanic->update(['is_verified' => !$mechanic->is_verified]);

        return back()->with('success', 'Mechanic "' . $mechanic->name . '" verification status updated!');
    }

    // 6. Admin: Toggle Tow Service Verification Status
    public function toggleTowVerify($id)
    {
        $this->authorizeAdmin();
        $towService = TowService::findOrFail($id);
        $towService->update(['is_verified' => !$towService->is_verified]);

        return back()->with('success', 'Tow Service "' . $towService->company_name . '" verification status updated!');
    }

    // 7. Admin: Delete a User Account
    public function deleteUser($id)
    {
        $this->authorizeAdmin();
        $targetUser = User::findOrFail($id);

        if ($targetUser->user_type === 'admin') {
            return back()->withErrors(['admin' => 'Cannot delete an Admin account.']);
        }

        $targetUser->delete();
        return back()->with('success', 'User account "' . $targetUser->full_name . '" deleted successfully.');
    }

    // 8. Admin: Delete Inappropriate Review & Recalculate Provider Rating
    public function deleteReview($id)
    {
        $this->authorizeAdmin();
        $review = Review::findOrFail($id);
        $providerId = $review->provider_id;
        $review->delete();

        // Recalculate remaining average rating
        $newAvg = Review::where('provider_id', $providerId)->avg('rating') ?? 0;
        Mechanic::where('user_id', $providerId)->update(['rating' => round($newAvg, 2)]);
        TowService::where('user_id', $providerId)->update(['rating' => round($newAvg, 2)]);

        return back()->with('success', 'Review deleted and provider rating recalculated.');
    }

    // 5. Add New Troubleshoot Guide (Admin)
    public function storeTroubleshootGuide(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'vehicle_category' => 'required|in:Bike,Three-Wheeler,Car,Lorry',
            'title'            => 'required|string|max:255',
            'difficulty'       => 'required|string|max:100',
            'symptoms'         => 'required|string',
            'steps'            => 'required|string',
            'tools_needed'     => 'nullable|string|max:255',
            'video_url'        => 'nullable|url|max:255',
    ]);

    // சாதாரண YouTube URL கொடுத்தால் தானாகவே Embed URL-ஆக மாற்றும் வசதி
    $videoUrl = $request->video_url;
    if (!empty($videoUrl)) {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
            $videoUrl = 'https://www.youtube.com/embed/' . $matches[1];
        }
    }

    TroubleshootGuide::create([
        'vehicle_category' => $request->vehicle_category,
        'title'            => $request->title,
        'difficulty'       => $request->difficulty,
        'symptoms'         => $request->symptoms,
        'steps'            => $request->steps,
        'tools_needed'     => $request->tools_needed,
        'video_url'        => $videoUrl,
    ]);

        return back()->with('success', 'New Troubleshoot Guide "' . $request->title . '" published successfully!');
    }

    // 6. Delete Troubleshoot Guide (Admin)
    public function deleteTroubleshootGuide($id)
    {
        $this->authorizeAdmin();
        $guide = TroubleshootGuide::findOrFail($id);
        $guide->delete();

        return back()->with('success', 'Troubleshoot guide removed successfully.');
    }
}
