<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_quote_id',
        'item_name',
        'quantity',
        'unit_price',
        'subtotal',
        'customer_comment',
        'sort_order',
    ];

    public function quote()
    {
        return $this->belongsTo(TransactionQuote::class, 'transaction_quote_id');
    }
}
