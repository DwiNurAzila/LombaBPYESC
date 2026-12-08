<?php

namespace App\Enums;

enum VendorVerificationStatus: string
{
    case UNVERIFIED = 'unverified';
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::UNVERIFIED => 'Belum Verifikasi',
            self::PENDING => 'Menunggu Review Admin',
            self::APPROVED => 'Disetujui',
            self::REJECTED => 'Ditolak',
        };
    }
}
