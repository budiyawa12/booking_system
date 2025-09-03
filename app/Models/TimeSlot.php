<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = 'time_slots';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'price_resident',
        'price_public',
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_time_slot')->withTimestamps();
    }

}
