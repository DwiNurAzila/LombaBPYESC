<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class VendorWorkspaceController extends Controller
{
    public function konsultasi()
    {
        $vendor = auth()->user()->vendorProfile;
        $bookings = Booking::whereHas('package', fn ($q) => $q->where('vendor_id', $vendor->id))
            ->with(['user', 'package'])
            ->latest()
            ->get();

        return view('vendor.konsultasi', compact('vendor', 'bookings'));
    }
}
