<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = \App\Models\Review::where('user_id', auth()->id())->with('tripPackage')->latest()->paginate(10);
        $bookings = \App\Models\Booking::where('user_id', auth()->id())->where('status', 'completed')->with('tripPackage')->get();
        return view('dashboard.reviews', compact('reviews', 'bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'trip_package_id' => 'required|exists:trip_packages,id',
            'booking_id' => 'required|exists:bookings,id',
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('reviews', 'public');
        }

        \App\Models\Review::create($validated);

        return redirect()->route('dashboard.reviews')->with('success', 'Ulasan berhasil ditambahkan!');
    }

    public function update(Request $request, \App\Models\Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($review->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($review->photo);
            }
            $validated['photo'] = $request->file('photo')->store('reviews', 'public');
        }

        $review->update($validated);

        return redirect()->route('dashboard.reviews')->with('success', 'Ulasan berhasil diperbarui!');
    }

    public function destroy(\App\Models\Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            abort(403);
        }

        if ($review->photo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($review->photo);
        }

        $review->delete();

        return redirect()->route('dashboard.reviews')->with('success', 'Ulasan berhasil dihapus!');
    }
}
