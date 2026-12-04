<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\Mechanic;
use App\Models\TowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Store Driver's Review & Recalculate Provider's Average Rating
    public function store(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // 1. Security Check: Only the owner driver can review
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Ensure job is completed and not already reviewed
        if ($serviceRequest->status !== 'completed') {
            return back()->withErrors(['review' => 'You can only review a completed service request.']);
        }

        if ($serviceRequest->review) {
            return back()->withErrors(['review' => 'You have already submitted a review for this request.']);
        }

        // 3. Validate Rating (1 to 5) & Comment
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Please select a star rating from 1 to 5.',
            'rating.min'      => 'Rating must be at least 1 star.',
            'rating.max'      => 'Rating cannot exceed 5 stars.',
        ]);

        // 4. Create Review Record in 'reviews' Table
        Review::create([
            'request_id'  => $serviceRequest->request_id,
            'user_id'     => Auth::id(),
            'provider_id' => $serviceRequest->provider_id,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
        ]);

        // 5. Recalculate Average Rating & Update Mechanic or TowService Table
        $averageRating = Review::where('provider_id', $serviceRequest->provider_id)->avg('rating');

        if ($serviceRequest->mechanic_id) {
            Mechanic::where('mechanic_id', $serviceRequest->mechanic_id)
                ->update(['rating' => round($averageRating, 2)]);
        } elseif ($serviceRequest->tow_id) {
            TowService::where('tow_id', $serviceRequest->tow_id)
                ->update(['rating' => round($averageRating, 2)]);
        }

        return back()->with('success', 'Thank you! Your rating and review have been submitted.');
    }
}