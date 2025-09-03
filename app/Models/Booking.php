<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $guarded = [];

    protected $fillable = [
        'user_id',
        'date',
        'time_slot_id',
        'status',
        'price',
        'payment'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function timeSlots()
    {
        return $this->belongsToMany(TimeSlot::class, 'booking_time_slot')->withTimestamps();
    }
}
