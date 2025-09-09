<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;  // <-- import Booking
use App\Models\Schedule; // <-- import Schedule

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'reg_no',
        'make',
        'model',
        'year',
        'type',
        'seats',
        'transmission',
        'daily_rate',
        'status',
        'image_path',
    ];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    public function schedules() {
        return $this->hasMany(Schedule::class);
    }
}
