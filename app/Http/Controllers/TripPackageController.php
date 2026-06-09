<?php

namespace App\Http\Controllers;

use App\Models\TripPackage;
use Illuminate\Http\Request;

class TripPackageController extends Controller
{
    // Menampilkan semua paket trip
    public function index(Request $request)
    {
        $query = TripPackage::with('destination')->where('status', 'available');

        // Filter berdasarkan harga
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $tripPackages = $query->paginate(6);
        return view('trips.index', compact('tripPackages'));
    }

    // Menampilkan detail paket trip
    public function show($id)
    {
        $tripPackage = TripPackage::with(['destination', 'reviews.user'])->findOrFail($id);
        $relatedTrips = TripPackage::where('destination_id', $tripPackage->destination_id)
            ->where('id', '!=', $id)
            ->where('status', 'available')
            ->take(3)
            ->get();
        
        return view('trips.show', compact('tripPackage', 'relatedTrips'));
    }
}