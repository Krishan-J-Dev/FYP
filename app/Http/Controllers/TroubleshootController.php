<?php

namespace App\Http\Controllers;

use App\Models\TroubleshootGuide;
use Illuminate\Http\Request;

class TroubleshootController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->query('category', 'All');
        $searchQuery = $request->query('q');

        $query = TroubleshootGuide::query();

        if ($selectedCategory !== 'All' && in_array($selectedCategory, ['Bike', 'Three-Wheeler', 'Car', 'Lorry'])) {
            $query->where('vehicle_category', $selectedCategory);
        }

        if (!empty($searchQuery)) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'like', '%' . $searchQuery . '%')
                  ->orWhere('symptoms', 'like', '%' . $searchQuery . '%');
            });
        }

        $guides = $query->orderBy('vehicle_category')->get();

        return view('troubleshoot.index', compact('guides', 'selectedCategory', 'searchQuery'));
    }
}