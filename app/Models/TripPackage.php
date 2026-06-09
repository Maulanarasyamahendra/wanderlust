<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripPackage extends Model {
    use HasFactory;
    protected $fillable = ['destination_id', 'package_name', 'description', 'price', 'duration_days', 'max_participants', 'available_date', 'end_date', 'status', 'includes'];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }
    public function bookings() {
        return $this->hasMany(Booking::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
}