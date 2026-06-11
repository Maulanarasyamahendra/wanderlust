<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = \App\Models\Review::with(['user', 'tripPackage', 'booking'])->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(\App\Models\Review $review)
    {
        if ($review->photo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($review->photo);
        }
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Ulasan berhasil dihapus oleh admin!');
    }
}
