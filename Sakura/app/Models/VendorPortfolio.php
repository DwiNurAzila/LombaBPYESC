<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorPortfolio extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'title',
        'description',
        'event_date',
        'venue_type',
        'city',
        'package_id',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 'visible');
    }

    public function vendor()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function images()
    {
        return $this->hasMany(VendorPortfolioImage::class, 'portfolio_id')
            ->orderByDesc('is_cover')
            ->orderBy('order_index')
            ->orderBy('id');
    }

    public function coverImage(): ?VendorPortfolioImage
    {
        return $this->images->firstWhere('is_cover', true) ?? $this->images->first();
    }

    public function coverUrl(): ?string
    {
        return $this->coverImage()?->publicUrl();
    }

    public function coverThumbnailUrl(): ?string
    {
        return $this->coverImage()?->thumbnailUrl();
    }
}
