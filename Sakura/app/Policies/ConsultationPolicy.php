<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function view(User $user, Consultation $consultation): bool
    {
        if ($user->isPelanggan()) {
            return $consultation->user_id === $user->id;
        }

        if ($user->isVendor()) {
            $vendor = $user->freshVendorProfile();
            return $vendor && $consultation->vendor_profile_id === $vendor->id;
        }

        return $user->isAdmin();
    }

    public function manageAsVendor(User $user, Consultation $consultation): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $consultation->vendor_profile_id;
    }
}
