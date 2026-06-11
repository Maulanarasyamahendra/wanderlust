<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripPackage;
use App\Models\Destination;
use Illuminate\Http\Request;

class TripPackageController extends Controller
{
    public function index()
    {
        $packages = TripPackage::with('destination')->latest()->paginate(10);
        return view('admin.trip-packages.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.trip-packages.form', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'package_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'available_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:available_date',
            'status' => 'required|in:available,full,cancelled',
            'includes' => 'nullable|string',
        ]);

        TripPackage::create($validated);

        return redirect()->route('admin.trip-packages.index')->with('success', 'Paket perjalanan berhasil ditambahkan.');
    }

    public function edit(TripPackage $tripPackage)
    {
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.trip-packages.form', compact('tripPackage', 'destinations'));
    }

    public function update(Request $request, TripPackage $tripPackage)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'package_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'available_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:available_date',
            'status' => 'required|in:available,full,cancelled',
            'includes' => 'nullable|string',
        ]);

        $tripPackage->update($validated);

        return redirect()->route('admin.trip-packages.index')->with('success', 'Paket perjalanan berhasil diperbarui.');
    }

    public function destroy(TripPackage $tripPackage)
    {
        $tripPackage->delete();
        return redirect()->route('admin.trip-packages.index')->with('success', 'Paket perjalanan berhasil dihapus.');
    }
}
