<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = ['cancellation_id', 'transaction_id', 'amount', 'proof_path', 'status', 'transferred_at', 'confirmed_at'];

    protected $casts = [
        'transferred_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function cancellation()
    {
        return $this->belongsTo(Cancellation::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
