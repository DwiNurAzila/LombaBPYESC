<?php

namespace App\Http\Controllers;

use App\Enums\VendorVerificationStatus;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Support\Facades\Gate;

class PelangganController extends Controller
{
    public function katalog()
    {
        $packages = Package::where('is_taken_down', false)
            ->whereHas('vendor', fn ($q) => $q->where('verification_status', VendorVerificationStatus::APPROVED->value))
            ->with(['vendor', 'galleries'])
            ->latest()
            ->get();

        return view('pelanggan.katalog', compact('packages'));
    }

    public function kalkulator()
    {
        return view('pelanggan.kalkulator');
    }

    public function pembanding()
    {
        $packages = Package::where('is_taken_down', false)
            ->whereHas('vendor', fn ($q) => $q->where('verification_status', VendorVerificationStatus::APPROVED->value))
            ->with('vendor')
            ->latest()
            ->take(3)
            ->get();

        return view('pelanggan.pembanding', compact('packages'));
    }

    public function konsultasi()
    {
        return view('pelanggan.konsultasi');
    }

    public function pesanan()
    {
        // Pelanggan hanya boleh melihat pesanannya sendiri
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['package.vendor'])
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('bookings'));
    }

    public function showPesanan(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load(['package.vendor']);

        return view('pelanggan.pesanan-detail', compact('booking'));
    }
}
