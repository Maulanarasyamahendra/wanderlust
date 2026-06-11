<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = \App\Models\Booking::with(['user', 'tripPackage.destination'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function edit(\App\Models\Booking $booking)
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, \App\Models\Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    public function destroy(\App\Models\Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}
