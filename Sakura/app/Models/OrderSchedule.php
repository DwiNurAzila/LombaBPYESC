<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'vendor_profile_id',
        'event_date',
        'status',
        'event_done_at',
        'customer_confirmed_done_at',
        'notes',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_done_at' => 'datetime',
        'customer_confirmed_done_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }
}
