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
        'cover_url',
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

    public function portfolios()
    {
        return $this->hasMany(VendorPortfolio::class, 'vendor_id')
            ->orderByDesc('event_date')
            ->orderByDesc('id');
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path ? \Illuminate\Support\Facades\Storage::url($this->logo_path) : null;
    }

    public function coverBannerUrl(): ?string
    {
        return $this->cover_url ? \Illuminate\Support\Facades\Storage::url($this->cover_url) : null;
    }

    public function verifications()
    {
        return $this->hasMany(VendorVerification::class, 'vendor_profile_id');
    }

    public function latestVerification()
    {
        return $this->hasOne(VendorVerification::class, 'vendor_profile_id')->latestOfMany();
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderSchedules()
    {
        return $this->hasMany(OrderSchedule::class);
    }

    public function availabilities()
    {
        return $this->hasMany(VendorAvailability::class);
    }

    public function pendingConsultationsCount(): int
    {
        return $this->consultations()->whereIn('status', ['pending', 'requested'])->count();
    }

    public function pendingPaymentsCount(): int
    {
        return Payment::whereHas('transaction', fn ($q) => $q->where('vendor_profile_id', $this->id))
            ->whereIn('status', ['pending', 'awaiting_vendor_confirmation'])
            ->count();
    }

    public function recalculateRating(): void
    {
        $visible = $this->reviews()->where('is_hidden', false);
        $avg = $visible->avg('rating') ?? 0;
        $count = $visible->count();

        $this->update([
            'rating' => round((float) $avg, 2),
            'review_count' => $count,
        ]);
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
