<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $guarded = [];


    protected $casts = [
        'days' => 'array',
        'social' => 'array',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
