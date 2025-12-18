<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicMapController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        $village = \App\Models\VillageProfile::first();
        return view('map.index', compact('categories', 'village'));
    }

    public function getLocations(Request $request)
    {
        $query = \App\Models\Location::with('category');

        if ($request->has('category') && $request->category != 'all') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->get());
    }
}
