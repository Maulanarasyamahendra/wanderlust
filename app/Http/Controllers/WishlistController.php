<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = \App\Models\Wishlist::where('user_id', auth()->id())->with(['tripPackage.destination'])->latest()->get();
        return view('dashboard.wishlist', compact('wishlists'));
    }

    public function destroy(\App\Models\Wishlist $wishlist)
    {
        if ($wishlist->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $wishlist->delete();

        return response()->json(['message' => 'Item berhasil dihapus dari Wishlist'], 200);
    }
}
