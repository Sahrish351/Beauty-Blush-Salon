<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stylist extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
        'bio',
        'specialization',
        'experience_years',
        'rating',
        'available_at_home',
        'available_at_salon',
        'is_active',
    ];

    // Stylist کے Time Slots
    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class);
    }

    // Stylist کی Appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // Available Time Slots
    public function availableSlots()
    {
        return $this->hasMany(TimeSlot::class)
            ->where('is_booked', false)
            ->where('is_active', true)
            ->where('date', '>=', now()->toDateString());
    }
}