<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'vendor_profile_id',
        'rating',
        'comment',
        'vendor_reply',
        'replied_at',
        'is_hidden',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
        'is_hidden' => 'boolean',
    ];

    public function reports()
    {
        return $this->hasMany(ReviewReport::class)->latest();
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }
}
