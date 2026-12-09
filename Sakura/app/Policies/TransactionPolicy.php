<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function view(User $user, Transaction $transaction): bool
    {
        if ($user->isPelanggan()) {
            return $transaction->user_id === $user->id;
        }

        if ($user->isVendor()) {
            $vendor = $user->freshVendorProfile();
            return $vendor && $transaction->vendor_profile_id === $vendor->id;
        }

        return $user->isAdmin();
    }

    public function actAsCustomer(User $user, Transaction $transaction): bool
    {
        return $user->isPelanggan() && $transaction->user_id === $user->id;
    }

    public function actAsVendor(User $user, Transaction $transaction): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $transaction->vendor_profile_id;
    }
}
