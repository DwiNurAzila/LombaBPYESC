<?php

namespace App\Services;

use App\Enums\VendorVerificationStatus;
use App\Models\Dispute;
use App\Models\ReviewReport;
use App\Models\VendorProfile;

class AdminBadgeService
{
    public static function pendingVerificationsCount(): int
    {
        return VendorProfile::where('verification_status', VendorVerificationStatus::PENDING->value)->count();
    }

    public static function openDisputesCount(): int
    {
        if (!config('sakura_admin.features.disputes', true)) {
            return 0;
        }

        return Dispute::where('status', 'open')->count();
    }

    public static function openReviewReportsCount(): int
    {
        if (!config('sakura_admin.features.review_reports', true)) {
            return 0;
        }

        return ReviewReport::whereIn('status', ['pending', 'open'])->count();
    }

    public static function isFeatureEnabled(?string $feature): bool
    {
        if ($feature === null) {
            return true;
        }

        return (bool) config("sakura_admin.features.{$feature}", true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function activeTabsFor(string $groupKey): array
    {
        $tabs = config("sakura_admin.tab_groups.{$groupKey}.tabs", []);

        return array_values(array_filter(
            $tabs,
            fn (array $tab): bool => static::isFeatureEnabled($tab['feature'] ?? null)
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function sidebarItems(): array
    {
        $items = [
            [
                'label' => 'Overview',
                'icon' => 'overview',
                'route' => 'admin.dashboard',
                'match' => ['admin.dashboard'],
                'badge' => 0,
                'visible' => true,
            ],
            [
                'label' => 'Validasi Vendor',
                'icon' => 'verification',
                'route' => 'admin.verification.index',
                'match' => ['admin.verification.*'],
                'badge' => static::pendingVerificationsCount(),
                'visible' => true,
            ],
        ];

        $transaksiTabs = static::activeTabsFor('transaksi');
        if (!empty($transaksiTabs)) {
            $items[] = [
                'label' => 'Transaksi',
                'icon' => 'transactions',
                'route' => $transaksiTabs[0]['route'],
                'match' => array_merge(...array_column($transaksiTabs, 'match')),
                'badge' => static::openDisputesCount(),
                'visible' => true,
            ];
        }

        $moderasiTabs = static::activeTabsFor('moderasi');
        if (!empty($moderasiTabs)) {
            $items[] = [
                'label' => 'Moderasi',
                'icon' => 'moderation',
                'route' => $moderasiTabs[0]['route'],
                'match' => array_merge(...array_column($moderasiTabs, 'match')),
                'badge' => static::openReviewReportsCount(),
                'visible' => true,
            ];
        }

        $items[] = [
            'label' => 'Inspirasi',
            'icon' => 'inspirations',
            'route' => 'admin.inspirations.index',
            'match' => ['admin.inspirations.*'],
            'badge' => 0,
            'visible' => true,
        ];

        $items[] = [
            'label' => 'Pengguna',
            'icon' => 'users',
            'route' => 'admin.users.index',
            'match' => ['admin.users.*'],
            'badge' => 0,
            'visible' => true,
        ];

        $sistemTabs = static::activeTabsFor('sistem');
        if (!empty($sistemTabs)) {
            $items[] = [
                'label' => 'Sistem',
                'icon' => 'system',
                'route' => $sistemTabs[0]['route'],
                'match' => array_merge(...array_column($sistemTabs, 'match')),
                'badge' => 0,
                'visible' => true,
            ];
        }

        return array_values(array_filter($items, fn (array $item) => $item['visible']));
    }
}
