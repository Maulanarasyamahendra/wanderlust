<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get Total Revenue from confirmed and completed bookings
        $totalRevenue = \App\Models\Booking::whereIn('status', ['confirmed', 'completed'])
                            ->where('payment_status', 'paid')
                            ->sum('total_price');

        $stats = [
            'users' => \App\Models\User::where('role', 'user')->count(),
            'destinations' => \App\Models\Destination::count(),
            'bookings' => \App\Models\Booking::count(),
            'trip_packages' => \App\Models\TripPackage::count(),
            'revenue' => $totalRevenue
        ];

        // Prepare chart data (Last 6 months bookings count)
        $chartData = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 5; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subMonths($i);
            $monthName = $date->translatedFormat('F');
            $chartData['labels'][] = $monthName;
            
            $count = \App\Models\Booking::whereMonth('created_at', $date->month)
                        ->whereYear('created_at', $date->year)
                        ->count();
                        
            $chartData['data'][] = $count;
        }

        return view('admin.dashboard', compact('stats', 'chartData'));
    }
}
