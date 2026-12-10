<?php

namespace App\Enums;

enum CostPos: string
{
    case VENUE = 'venue';
    case KATERING = 'katering';
    case DEKORASI = 'dekorasi';
    case DOKUMENTASI = 'dokumentasi';
    case LAINNYA = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::VENUE => 'Venue / Gedung',
            self::KATERING => 'Katering',
            self::DEKORASI => 'Dekorasi',
            self::DOKUMENTASI => 'Dokumentasi',
            self::LAINNYA => 'Lainnya',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * Kunci pos pada konfigurasi alokasi kalkulator => nilai enum pos biaya paket.
     */
    public static function fromCalculatorKey(string $key): self
    {
        return match ($key) {
            'venue' => self::VENUE,
            'catering' => self::KATERING,
            'decoration' => self::DEKORASI,
            'documentation' => self::DOKUMENTASI,
            default => self::LAINNYA,
        };
    }
}
