<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_number',
        'transaction_id',
        'transaction_quote_id',
        'terms_snapshot',
        'customer_signed_name',
        'customer_signed_at',
        'vendor_signed_name',
        'vendor_signed_at',
    ];

    protected $casts = [
        'customer_signed_at' => 'datetime',
        'vendor_signed_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function quote()
    {
        return $this->belongsTo(TransactionQuote::class, 'transaction_quote_id');
    }
}
