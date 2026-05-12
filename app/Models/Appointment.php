<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'stylist_id',
        'time_slot_id',
        'service_type',
        'status',
        'address',
        'notes',
        'service_price',
        'booking_fee',
        'appointment_date',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    // Appointment کا Client
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Appointment کی Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Appointment کا Stylist
    public function stylist()
    {
        return $this->belongsTo(Stylist::class);
    }

    // Appointment کا Time Slot
    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    // Appointment کی Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Status Check Functions
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}