<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'version',
        'status',
        'total_amount',
        'dp_percentage',
        'retention_percentage',
        'dp_due_date',
        'final_due_date',
        'retention_due_date',
        'notes',
        'customer_feedback',
        'approved_at',
    ];

    protected $casts = [
        'dp_due_date' => 'date',
        'final_due_date' => 'date',
        'retention_due_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function isLocked(): bool
    {
        return $this->status === 'approved';
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    public function cancellationRules()
    {
        return $this->hasMany(QuoteCancellationRule::class)->orderByDesc('days_before_event');
    }
}
