<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VendorPortfolio;

class VendorPortfolioPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isVendor() && ($user->freshVendorProfile()?->isApproved() ?? false);
    }

    public function create(User $user): bool
    {
        return $user->isVendor() && ($user->freshVendorProfile()?->isApproved() ?? false);
    }

    public function update(User $user, VendorPortfolio $portfolio): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $portfolio->vendor_id;
    }

    public function delete(User $user, VendorPortfolio $portfolio): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $portfolio->vendor_id;
    }
}
