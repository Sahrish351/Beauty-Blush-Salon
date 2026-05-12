<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'at_salon_price',
        'at_home_price',
        'duration_minutes',
        'image',
        'is_active',
    ];

    // Service کی Category
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    // Service کی Appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}