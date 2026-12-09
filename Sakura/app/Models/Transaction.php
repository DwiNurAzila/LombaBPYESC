<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'consultation_id',
        'user_id',
        'vendor_profile_id',
        'package_id',
        'event_date',
        'status',
        'total_amount',
        'cancellation_reason',
        'cancelled_at',
        'completed_at',
    ];

    protected $casts = [
        'event_date' => 'date',
        'status' => TransactionStatus::class,
        'cancelled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public static function generateCode(): string
    {
        return 'TRX-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    public function hasApprovedQuote(): bool
    {
        return $this->quotes()->where('status', 'approved')->exists();
    }

    public function canBeCancelled(): bool
    {
        $status = $this->status instanceof TransactionStatus ? $this->status : TransactionStatus::from($this->status);

        if (!in_array($status, [
            TransactionStatus::PENDING_QUOTE,
            TransactionStatus::PENDING_CUSTOMER_APPROVAL,
            TransactionStatus::PENDING_PAYMENT,
        ], true)) {
            return false;
        }

        // Sebelum DP dibayar / dikonfirmasi
        return !$this->payments()->where('status', 'accepted')->exists()
            && !$this->paymentSchedules()->where('status', 'paid')->exists();
    }

    public function canReceiveReview(): bool
    {
        $status = $this->status instanceof TransactionStatus ? $this->status : TransactionStatus::from($this->status);

        return $status === TransactionStatus::COMPLETED && !$this->review()->exists();
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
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

    public function quotes()
    {
        return $this->hasMany(TransactionQuote::class)->orderByDesc('version');
    }

    public function latestQuote()
    {
        return $this->hasOne(TransactionQuote::class)->latestOfMany('version');
    }

    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class)->orderBy('sort_order');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function orderSchedule()
    {
        return $this->hasOne(OrderSchedule::class);
    }

    public function documentations()
    {
        return $this->hasMany(Documentation::class)->latest();
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class)->orderBy('id');
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    public function cancellations()
    {
        return $this->hasMany(Cancellation::class)->latest();
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class)->latest();
    }

    public function rescheduleRequests()
    {
        return $this->hasMany(RescheduleRequest::class)->latest();
    }

    public function disputes()
    {
        return $this->hasMany(Dispute::class)->latest();
    }
}
