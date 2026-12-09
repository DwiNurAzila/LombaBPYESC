<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspiration extends Model
{
    use HasFactory;

    protected $fillable = ['created_by', 'title', 'slug', 'theme', 'content', 'status'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(InspirationImage::class)->orderByDesc('is_cover')->orderBy('sort_order')->orderBy('id');
    }

    public function coverUrl(): ?string
    {
        $img = $this->images->firstWhere('is_cover', true) ?? $this->images->first();

        return $img ? \Illuminate\Support\Facades\Storage::url($img->image_path) : null;
    }
}
