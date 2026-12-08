<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;

class PackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isVendor() && ($user->vendorProfile?->isApproved() ?? false);
    }

    public function view(User $user, Package $package): bool
    {
        return $user->isVendor()
            && ($user->vendorProfile?->isApproved() ?? false)
            && $user->vendorProfile->id === $package->vendor_id;
    }

    public function create(User $user): bool
    {
        return $user->isVendor() && ($user->vendorProfile?->isApproved() ?? false);
    }

    public function update(User $user, Package $package): bool
    {
        return $user->isVendor()
            && ($user->vendorProfile?->isApproved() ?? false)
            && $user->vendorProfile->id === $package->vendor_id;
    }

    public function delete(User $user, Package $package): bool
    {
        return $user->isVendor()
            && ($user->vendorProfile?->isApproved() ?? false)
            && $user->vendorProfile->id === $package->vendor_id;
    }
}
