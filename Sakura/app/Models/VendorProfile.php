<?php

namespace App\Models;

use App\Enums\VendorVerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    use HasFactory;

    protected $table = 'vendor_profiles';

    protected $fillable = [
        'user_id',
        'brand_name',
        'address',
        'description',
        'logo_path',
        'rating',
        'review_count',
        'verification_status',
        'ktp_file',
        'selfie_ktp_file',
        'office_photo_file',
        'business_whatsapp',
        'nib',
        'npwp',
        'social_media',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'rejection_reason',
    ];

    protected $casts = [
        'verification_status' => VendorVerificationStatus::class,
        'rating' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'vendor_id');
    }

    public function verifications()
    {
        return $this->hasMany(VendorVerification::class, 'vendor_profile_id');
    }

    public function latestVerification()
    {
        return $this->hasOne(VendorVerification::class, 'vendor_profile_id')->latestOfMany();
    }

    public function isUnverified(): bool
    {
        return $this->verification_status === VendorVerificationStatus::UNVERIFIED;
    }

    public function isPending(): bool
    {
        return $this->verification_status === VendorVerificationStatus::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->verification_status === VendorVerificationStatus::APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->verification_status === VendorVerificationStatus::REJECTED;
    }
}
