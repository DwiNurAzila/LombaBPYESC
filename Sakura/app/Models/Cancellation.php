<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    use HasFactory;

    protected $fillable = ['transaction_id', 'requested_by', 'cancelled_by_role', 'reason', 'refund_amount', 'status'];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
