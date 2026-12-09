<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_profile_id',
        'package_id',
        'event_date',
        'initial_message',
        'status',
        'media_type',
        'meeting_date',
        'meeting_time',
        'meeting_location',
        'rejection_reason',
        'responded_at',
        'expires_at',
    ];

    protected $casts = [
        'event_date' => 'date',
        'meeting_date' => 'date',
        'responded_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Rule 9: Konsultasi yang tidak dibalas vendor lebih dari 2x24 jam menjadi expired.
     */
    public static function expireOverdue(): void
    {
        $overdueIds = static::where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->pluck('id');

        if ($overdueIds->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($overdueIds) {
            static::whereIn('id', $overdueIds)->update(['status' => 'expired']);
            Transaction::whereIn('consultation_id', $overdueIds)
                ->where('status', TransactionStatus::PENDING_QUOTE->value)
                ->update(['status' => TransactionStatus::EXPIRED->value]);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at')->orderBy('id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}
