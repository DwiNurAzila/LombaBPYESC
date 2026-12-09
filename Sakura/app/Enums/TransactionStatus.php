<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case PENDING_QUOTE = 'pending_quote';
    case PENDING_CUSTOMER_APPROVAL = 'pending_customer_approval';
    case PENDING_PAYMENT = 'pending_payment';
    case SCHEDULED = 'scheduled';
    case EVENT_DONE = 'event_done';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_QUOTE => 'Menunggu Rincian Biaya',
            self::PENDING_CUSTOMER_APPROVAL => 'Menunggu Persetujuan Pelanggan',
            self::PENDING_PAYMENT => 'Menunggu Pembayaran DP',
            self::SCHEDULED => 'Terjadwal (DP Terkonfirmasi)',
            self::EVENT_DONE => 'Acara Selesai (Menunggu Pelunasan)',
            self::COMPLETED => 'Selesai (Lunas)',
            self::CANCELLED => 'Dibatalkan',
            self::EXPIRED => 'Kedaluwarsa',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING_QUOTE => 'bg-slate-100 text-slate-700',
            self::PENDING_CUSTOMER_APPROVAL => 'bg-amber-100 text-amber-800',
            self::PENDING_PAYMENT => 'bg-orange-100 text-orange-800',
            self::SCHEDULED => 'bg-blue-100 text-blue-800',
            self::EVENT_DONE => 'bg-purple-100 text-purple-800',
            self::COMPLETED => 'bg-green-100 text-green-800',
            self::CANCELLED => 'bg-red-100 text-red-700',
            self::EXPIRED => 'bg-gray-200 text-gray-600',
        };
    }
}
