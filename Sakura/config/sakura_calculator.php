<?php

return [
    /*
     * Alokasi persentase per pos anggaran.
     * Total persentase untuk setiap tipe venue HARUS 100.
     */
    'allocations' => [
        'indoor' => [
            'venue' => ['label' => 'Venue / Gedung', 'percentage' => 35],
            'catering' => ['label' => 'Katering', 'percentage' => 30],
            'decoration' => ['label' => 'Dekorasi', 'percentage' => 15],
            'documentation' => ['label' => 'Dokumentasi', 'percentage' => 10],
            'other' => ['label' => 'Lain-lain', 'percentage' => 10],
        ],
        'outdoor' => [
            'venue' => ['label' => 'Venue / Lokasi Outdoor', 'percentage' => 25],
            'catering' => ['label' => 'Katering', 'percentage' => 30],
            'decoration' => ['label' => 'Dekorasi & Tata Cahaya', 'percentage' => 22],
            'documentation' => ['label' => 'Dokumentasi', 'percentage' => 10],
            'other' => ['label' => 'Lain-lain', 'percentage' => 13],
        ],
    ],

    /*
     * Batas minimum budget per tamu (dalam Rupiah).
     */
    'min_budget_per_guest' => 150000,

    /*
     * Batas penggunaan gratis sebelum fitur premium/berbayar (untuk preview freemium).
     */
    'free_monthly_limit' => 5,
];
