<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'name',
        'description',
        'base_price',
        'guest_capacity',
        'duration_hours',
        'location',
        'has_catering',
        'has_decoration',
        'has_documentation',
        'is_taken_down',
        'takedown_reason',
    ];

    protected $casts = [
        'has_catering' => 'boolean',
        'has_decoration' => 'boolean',
        'has_documentation' => 'boolean',
        'is_taken_down' => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function galleries()
    {
        return $this->hasMany(PackageGallery::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
