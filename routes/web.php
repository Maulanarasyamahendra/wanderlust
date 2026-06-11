<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TripPackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{id}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/dashboard', function () {
    $pemesananAktif = auth()->check() ? \App\Models\Booking::where('user_id', auth()->id())->where('status', 'confirmed')->count() : 0;
    $recentBookings = auth()->check() ? \App\Models\Booking::with('tripPackage.destination')->where('user_id', auth()->id())->latest()->take(5)->get() : collect();
    return view('dashboard', compact('pemesananAktif', 'recentBookings'));
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/trips', [TripPackageController::class, 'index'])->name('trips.index');
    Route::get('/trips/{id}', [TripPackageController::class, 'show'])->name('trips.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard pages
    Route::get('/dashboard/bookings', function () {
        $query = \App\Models\Booking::with('tripPackage.destination')->where('user_id', auth()->id());

        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('tripPackage', function($q2) use ($search) {
                    $q2->where('package_name', 'like', "%{$search}%");
                })->orWhere('booking_code', 'like', "%{$search}%");
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $bookings = $query->latest()->paginate(10);
        return view('dashboard.bookings', compact('bookings'));
    })->name('dashboard.bookings');

    Route::get('/dashboard/reviews', [\App\Http\Controllers\ReviewController::class, 'index'])->name('dashboard.reviews');
    Route::post('/dashboard/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('dashboard.reviews.store');
    Route::put('/dashboard/reviews/{review}', [\App\Http\Controllers\ReviewController::class, 'update'])->name('dashboard.reviews.update');
    Route::delete('/dashboard/reviews/{review}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->name('dashboard.reviews.destroy');

    Route::get('/dashboard/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('dashboard.wishlist');
    Route::delete('/dashboard/wishlist/{wishlist}', [\App\Http\Controllers\WishlistController::class, 'destroy'])->name('dashboard.wishlist.destroy');

    Route::get('/dashboard/bookings/create', [\App\Http\Controllers\BookingController::class, 'create'])->name('dashboard.bookings.create');
    Route::post('/dashboard/bookings', [\App\Http\Controllers\BookingController::class, 'store'])->name('dashboard.bookings.store');

    Route::get('/dashboard/faq', function () {
        return view('dashboard.faq');
    })->name('dashboard.faq');

    Route::get('/dashboard/profile', function () {
        return view('dashboard.profile');
    })->name('dashboard.profile');

    Route::get('/dashboard/settings', function () {
        return view('dashboard.settings');
    })->name('dashboard.settings');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    // Ulasan Admin Routes
    Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::resource('destinations', \App\Http\Controllers\Admin\DestinationController::class);
    Route::resource('trip-packages', \App\Http\Controllers\Admin\TripPackageController::class);
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class)->except(['create', 'store']);
});

require __DIR__.'/auth.php';
