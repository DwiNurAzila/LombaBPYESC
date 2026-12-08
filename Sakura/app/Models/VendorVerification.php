<?php

namespace App\Models;

use App\Enums\VendorVerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_profile_id',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'notes',
        'submitted_at',
    ];

    protected $casts = [
        'status' => VendorVerificationStatus::class,
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_profile_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function details()
    {
        return $this->hasMany(VendorVerificationDetail::class);
    }
}
