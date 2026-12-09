<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VendorPortfolioImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_id',
        'image_url',
        'thumbnail_url',
        'caption',
        'is_cover',
        'order_index',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
        'order_index' => 'integer',
    ];

    public function portfolio()
    {
        return $this->belongsTo(VendorPortfolio::class, 'portfolio_id');
    }

    public function publicUrl(): string
    {
        return Storage::url($this->image_url);
    }

    public function thumbnailUrl(): string
    {
        return Storage::url($this->thumbnail_url ?: $this->image_url);
    }
}
