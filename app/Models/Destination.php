<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model {
    use HasFactory;
    protected $fillable = ['name', 'location', 'description', 'image', 'price_range', 'facilities', 'status'];

    public function tripPackages() {
        return $this->hasMany(TripPackage::class);
    }
}