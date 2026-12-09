<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspirationImage extends Model
{
    use HasFactory;

    protected $fillable = ['inspiration_id', 'image_path', 'is_cover', 'sort_order'];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    public function inspiration()
    {
        return $this->belongsTo(Inspiration::class);
    }
}
