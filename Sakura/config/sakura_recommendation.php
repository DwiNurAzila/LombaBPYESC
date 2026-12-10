<?php

return [
    /*
     * Bobot skor kecocokan paket (total 100).
     * Ubah di sini agar penyaringan rekomendasi mudah disesuaikan.
     */
    'weights' => [
        'price' => 35,
        'capacity' => 20,
        'venue_type' => 15,
        'rating' => 15,
        'focus' => 15,
    ],

    // Rasio harga terhadap budget yang dianggap ideal (0,6 - 1,0).
    'ideal_price_ratio_min' => 0.6,

    // Skor tipe tempat: sama persis vs paket yang mendukung indoor & outdoor.
    'venue_type_scores' => [
        'exact' => 15,
        'both' => 10,
    ],

    // Paket dengan ulasan di bawah ambang ini mendapat skor rating netral.
    'rating' => [
        'min_reviews' => 3,
        'neutral_score' => 7.5,
        'max_rating' => 5,
    ],

    // Ambang minimum skor yang ditampilkan serta jumlah kartu.
    'min_score' => 40,
    'max_cards' => 3,

    /*
     * Kelonggaran paket "mendekati" ketika tidak ada paket yang lolos.
     * Budget boleh sampai 120%, kapasitas bergeser 10% dari rentang.
     */
    'near_miss' => [
        'budget_ceiling_ratio' => 1.2,
        'capacity_tolerance_ratio' => 0.10,
        'max_cards' => 3,
    ],

    // Input identik dalam rentang menit ini tidak membuat baris riwayat baru.
    'duplicate_window_minutes' => 2,
];
