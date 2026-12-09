<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;

class PackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isVendor() && ($user->freshVendorProfile()?->isApproved() ?? false);
    }

    public function view(User $user, Package $package): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $package->vendor_id;
    }

    public function create(User $user): bool
    {
        return $user->isVendor() && ($user->freshVendorProfile()?->isApproved() ?? false);
    }

    public function update(User $user, Package $package): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $package->vendor_id;
    }

    public function delete(User $user, Package $package): bool
    {
        $vendor = $user->freshVendorProfile();

        return $user->isVendor()
            && ($vendor?->isApproved() ?? false)
            && $vendor->id === $package->vendor_id;
    }
}
