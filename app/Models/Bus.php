<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
        'bus_number', 'route',
        'total_seats', 'available_seats', 'departure_time', 'driver_id'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

     public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
