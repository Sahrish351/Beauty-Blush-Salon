<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = [
        'stylist_id',
        'date',
        'start_time',
        'end_time',
        'is_booked',
        'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'is_booked' => 'boolean',
        'is_active' => 'boolean',
    ];

    // TimeSlot کا Stylist
    public function stylist()
    {
        return $this->belongsTo(Stylist::class);
    }

    // TimeSlot کی Appointment
    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }
}