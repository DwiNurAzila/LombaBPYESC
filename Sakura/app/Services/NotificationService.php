<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\PaymentSchedule;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public static function send(User|int $user, string $type, string $title, string $message, ?string $link = null): AppNotification
    {
        $userId = $user instanceof User ? $user->id : $user;

        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
        ]);
    }

    public static function notifyAdmins(string $type, string $title, string $message, ?string $link = null): void
    {
        User::where('role', 'admin')->where('status', 'active')->pluck('id')
            ->each(fn (int $adminId) => static::send($adminId, $type, $title, $message, $link));
    }

    /**
     * Pengingat jatuh tempo otomatis (H-3 dan H-1) untuk pelanggan.
     */
    public static function dispatchDueRemindersForUser(User $user): void
    {
        if (!$user->isPelanggan()) {
            return;
        }

        $upcoming = PaymentSchedule::whereHas('transaction', fn ($q) => $q->where('user_id', $user->id))
            ->whereIn('status', ['unpaid', 'rejected', 'overdue'])
            ->whereNotNull('due_date')
            ->with('transaction')
            ->get();

        foreach ($upcoming as $schedule) {
            $daysLeft = (int) round(now()->startOfDay()->diffInDays($schedule->due_date->startOfDay(), false));
            if (!in_array($daysLeft, [1, 3], true)) {
                continue;
            }

            $type = "due_reminder_h{$daysLeft}_{$schedule->id}";
            $alreadySent = AppNotification::where('user_id', $user->id)->where('type', $type)->exists();
            if ($alreadySent) {
                continue;
            }

            static::send(
                $user->id,
                $type,
                "Pengingat Jatuh Tempo H-{$daysLeft}",
                "Pembayaran {$schedule->term_name} sebesar Rp " . number_format($schedule->amount, 0, ',', '.') . " untuk {$schedule->transaction->transaction_code} jatuh tempo pada {$schedule->due_date->format('d M Y')}.",
                route('pelanggan.transaksi.show', $schedule->transaction_id)
            );
        }
    }

    public static function recentForUser(User $user, int $limit = 8): Collection
    {
        return AppNotification::where('user_id', $user->id)->latest()->take($limit)->get();
    }
}
