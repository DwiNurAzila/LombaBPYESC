<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason',
        'target',
        'is_active',
        'estimated_end',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'estimated_end' => 'datetime',
    ];

    /**
     * Helper untuk mendapatkan data maintenance yang sedang aktif.
     */
    public static function getActive()
    {
        return self::where('is_active', true)->latest()->first();
    }
}