<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteCancellationRule extends Model
{
    use HasFactory;

    protected $fillable = ['transaction_quote_id', 'days_before_event', 'customer_refund_percentage', 'description'];

    public function quote()
    {
        return $this->belongsTo(TransactionQuote::class, 'transaction_quote_id');
    }
}
