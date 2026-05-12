<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'profile_photo',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Check if user is Admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Check if user is Client
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    // User کی Appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // User کی Payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}