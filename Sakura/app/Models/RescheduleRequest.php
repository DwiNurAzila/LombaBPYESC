<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RescheduleRequest extends Model
{
    use HasFactory;

    protected $fillable = ['transaction_id', 'requested_by', 'old_event_date', 'new_event_date', 'reason', 'status', 'vendor_note', 'responded_at'];

    protected $casts = [
        'old_event_date' => 'date',
        'new_event_date' => 'date',
        'responded_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
