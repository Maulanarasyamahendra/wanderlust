<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    // Menampilkan semua destinasi
    public function index()
    {
        $destinations = Destination::where('status', 'active')->paginate(6);
        return view('destinations.index', compact('destinations'));
    }

    // Menampilkan detail destinasi
    public function show($id)
    {
        $destination = Destination::with('tripPackages')->findOrFail($id);
        return view('destinations.show', compact('destination'));
    }
}