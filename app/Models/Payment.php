<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id',
        'user_id',
        'stripe_payment_id',
        'stripe_payment_intent',
        'amount',
        'currency',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // Payment کی Appointment
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Payment کا User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Check if paid
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}