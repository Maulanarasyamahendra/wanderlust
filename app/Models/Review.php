<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'trip_package_id', 'booking_id', 'rating', 'title', 'review_text', 'photo'];

    public function user() { return $this->belongsTo(User::class); }
    public function tripPackage() { return $this->belongsTo(TripPackage::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
}