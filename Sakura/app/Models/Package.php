<?php

namespace App\Models;

use App\Enums\VendorVerificationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'package_category_id',
        'name',
        'description',
        'base_price',
        'guest_capacity',
        'duration_hours',
        'location',
        'venue_type',
        'theme',       
        'has_catering',
        'has_decoration',
        'has_documentation',
        'status',
        'is_taken_down',
        'takedown_reason',
    ];

    protected $casts = [
        'has_catering' => 'boolean',
        'has_decoration' => 'boolean',
        'has_documentation' => 'boolean',
        'is_taken_down' => 'boolean',
    ];

    public function scopeCatalogVisible(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('is_taken_down', false)
            ->whereHas('vendor', fn ($q) => $q->where('verification_status', VendorVerificationStatus::APPROVED->value));
    }

    public function coverUrl(): ?string
    {
        $image = $this->images->firstWhere('is_cover', true) ?? $this->images->first();
        if ($image) {
            return $image->publicUrl();
        }

        $gallery = $this->galleries->first();
        if ($gallery) {
            return \Illuminate\Support\Facades\Storage::url($gallery->file_path);
        }

        return null;
    }

    public function coverThumbnailUrl(): ?string
    {
        $image = $this->images->firstWhere('is_cover', true) ?? $this->images->first();
        if ($image) {
            return $image->thumbnailUrl();
        }

        $gallery = $this->galleries->first();
        if ($gallery) {
            return \Illuminate\Support\Facades\Storage::url($gallery->file_path);
        }

        return null;
    }

    public function hasCoverImage(): bool
    {
        return $this->images()->where('is_cover', true)->exists();
    }

    public function vendor()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }

    public function images()
    {
        return $this->hasMany(PackageImage::class)->orderByDesc('is_cover')->orderBy('sort_order')->orderBy('id');
    }

    public function galleries()
    {
        return $this->hasMany(PackageGallery::class);
    }

    public function portfolios()
    {
        return $this->hasMany(VendorPortfolio::class, 'package_id');
    }

    public function costBreakdowns()
    {
        return $this->hasMany(PackageCostBreakdown::class)->orderBy('sort_order')->orderBy('id');
    }

    public function facilities()
    {
        return $this->hasMany(PackageFacility::class)->orderBy('sort_order')->orderBy('id');
    }

    public function timelines()
    {
        return $this->hasMany(PackageTimeline::class)->orderBy('sort_order')->orderBy('id');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function takedowns()
    {
        return $this->hasMany(PackageTakedown::class)->latest();
    }
}
