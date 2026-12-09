<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Feature Flags Menu Admin
    |--------------------------------------------------------------------------
    | Ubah nilai ke false untuk menyembunyikan fitur/tab yang belum siap demo.
    | Jika seluruh tab pada suatu menu nonaktif, menu sidebar ikut tersembunyi.
    */
    'features' => [
        'disputes' => env('ADMIN_FEATURE_DISPUTES', true),
        'package_moderation' => env('ADMIN_FEATURE_MODERATION', true),
        'review_reports' => env('ADMIN_FEATURE_REVIEW_REPORTS', true),
        'audit_logs' => env('ADMIN_FEATURE_AUDIT_LOGS', true),
        'maintenance' => env('ADMIN_FEATURE_MAINTENANCE', true),
        'subscriptions' => env('ADMIN_FEATURE_SUBSCRIPTIONS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Tab untuk Menu Bertab Admin
    |--------------------------------------------------------------------------
    */
    'tab_groups' => [
        'transaksi' => [
            'title' => 'Transaksi',
            'subtitle' => 'Pantau transaksi berjalan, riwayat selesai/batal, serta penyelesaian sengketa.',
            'tabs' => [
                [
                    'label' => 'Monitoring',
                    'route' => 'admin.transactions.index',
                    'match' => ['admin.transactions.index', 'admin.transactions.show'],
                    'feature' => null,
                ],
                [
                    'label' => 'Riwayat',
                    'route' => 'admin.transactions.history',
                    'match' => ['admin.transactions.history'],
                    'feature' => null,
                ],
                [
                    'label' => 'Sengketa',
                    'route' => 'admin.disputes.index',
                    'match' => ['admin.disputes.*'],
                    'feature' => 'disputes',
                ],
            ],
        ],
        'moderasi' => [
            'title' => 'Moderasi',
            'subtitle' => 'Tinjau paket bermasalah dan laporan ulasan dari pengguna.',
            'tabs' => [
                [
                    'label' => 'Takedown Paket',
                    'route' => 'admin.packages.index',
                    'match' => ['admin.packages.*'],
                    'feature' => 'package_moderation',
                ],
                [
                    'label' => 'Laporan Review',
                    'route' => 'admin.reviews.reports',
                    'match' => ['admin.reviews.*'],
                    'feature' => 'review_reports',
                ],
            ],
        ],
        'sistem' => [
            'title' => 'Sistem',
            'subtitle' => 'Kelola pengaturan platform, dokumen wajib verifikasi, maintenance, audit log, dan langganan.',
            'tabs' => [
                [
                    'label' => 'Pengaturan',
                    'route' => 'admin.settings.index',
                    'match' => ['admin.settings.*'],
                    'feature' => null,
                ],
                [
                    'label' => 'Dokumen Wajib',
                    'route' => 'admin.documents.index',
                    'match' => ['admin.documents.*'],
                    'feature' => null,
                ],
                [
                    'label' => 'Maintenance',
                    'route' => 'admin.maintenance.index',
                    'match' => ['admin.maintenance.*'],
                    'feature' => 'maintenance',
                ],
                [
                    'label' => 'Audit Log',
                    'route' => 'admin.audit-logs.index',
                    'match' => ['admin.audit-logs.*'],
                    'feature' => 'audit_logs',
                ],
                [
                    'label' => 'Langganan & Paket',
                    'route' => 'admin.subscriptions.index',
                    'match' => ['admin.subscriptions.*'],
                    'feature' => 'subscriptions',
                ],
            ],
        ],
    ],
];
