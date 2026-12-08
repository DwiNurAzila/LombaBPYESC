<?php

namespace App\Models;

/**
 * Alias model agar referensi lama ke App\Models\Vendor tetap bekerja
 * dengan tabel vendor_profiles.
 */
class Vendor extends VendorProfile
{
    protected $table = 'vendor_profiles';
}
