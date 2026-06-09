<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'trip_package_id', 'booking_code', 'booking_date', 'participants', 'total_price', 'status', 'payment_status', 'notes'];

    public function user() { return $this->belongsTo(User::class); }
    public function tripPackage() { return $this->belongsTo(TripPackage::class); }
    public function review() { return $this->hasOne(Review::class); }
}