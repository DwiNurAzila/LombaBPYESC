<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorAvailability extends Model
{
    use HasFactory;

    protected $table = 'vendor_availability';

    protected $fillable = [
        'vendor_profile_id',
        'date',
        'status',
        'transaction_id',
        'notes',
        'expires_at',
    ];

    protected $casts = [
        'date' => 'date',
        'expires_at' => 'datetime',
    ];

    public static function expireHeld(): void
    {
        static::where('status', 'held')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->delete();
    }

    public static function setStatusForDate(int $vendorProfileId, string $date, array $attributes): self
    {
        $existing = static::where('vendor_profile_id', $vendorProfileId)
            ->whereDate('date', $date)
            ->first();

        if ($existing) {
            $existing->update($attributes);
            return $existing;
        }

        return static::create(array_merge([
            'vendor_profile_id' => $vendorProfileId,
            'date' => $date,
        ], $attributes));
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
