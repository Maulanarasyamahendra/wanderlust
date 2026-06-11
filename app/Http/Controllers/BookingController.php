<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function create()
    {
        $packages = \App\Models\TripPackage::with('destination')->where('status', 'available')->get();
        return view('dashboard.bookings.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trip_package_id' => 'required|exists:trip_packages,id',
            'booking_date'    => 'required|date',
            'participants'    => 'required|integer|min:1|max:10',
            'notes'           => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $package = \App\Models\TripPackage::findOrFail($validated['trip_package_id']);

        $booking = new \App\Models\Booking();
        $booking->user_id         = auth()->id();
        $booking->trip_package_id = $package->id;
        $booking->booking_code    = 'BKG-' . strtoupper(uniqid());
        $booking->booking_date    = $validated['booking_date'];
        $booking->participants    = $validated['participants'];
        $booking->total_price     = $package->price * $validated['participants'];
        $booking->status          = 'pending';
        $booking->payment_status  = 'unpaid';
        $booking->notes           = $validated['notes'] ?? null;
        $booking->save();

        return response()->json([
            'message' => 'Pesanan berhasil dibuat!',
            'booking' => $booking->load('tripPackage.destination')
        ], 201);
    }
}
