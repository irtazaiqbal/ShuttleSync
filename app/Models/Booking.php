<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const PENDING = 0;

    public const APPROVED = 1;

    public const REJECTED = 2;

    protected $fillable = ['user_id', 'bus_id', 'status', 'booking_date'];

    protected $casts = ['status' => 'integer', 'booking_date' => 'date'];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
