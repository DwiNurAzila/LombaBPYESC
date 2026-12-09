<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        NotificationService::dispatchDueRemindersForUser($user);

        $notifications = AppNotification::where('user_id', $user->id)
            ->latest()
            ->take(50)
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(AppNotification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        if ($notification->link) {
            return redirect($notification->link);
        }

        return back()->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    public function markAllRead()
    {
        AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
