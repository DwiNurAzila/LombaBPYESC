<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ($user->isPelanggan()) {
            return $booking->user_id === $user->id;
        }

        if ($user->isVendor() && $user->vendorProfile) {
            return $booking->package?->vendor_id === $user->vendorProfile->id;
        }

        return $user->isAdmin();
    }
}
