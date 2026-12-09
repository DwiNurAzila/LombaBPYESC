<?php

namespace App\Http\Controllers;

use App\Models\VendorAvailability;
use Illuminate\Http\Request;

class VendorCalendarController extends Controller
{
    public function index()
    {
        VendorAvailability::expireHeld();

        $vendor = auth()->user()->vendorProfile;
        $availabilities = $vendor->availabilities()
            ->with('transaction.user')
            ->orderBy('date')
            ->get();

        return view('vendor.calendar.index', compact('vendor', 'availabilities'));
    }

    public function block(Request $request)
    {
        $vendor = auth()->user()->vendorProfile;

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:255',
        ]);

        $existing = $vendor->availabilities()->whereDate('date', $validated['date'])->first();
        if ($existing && $existing->status === 'booked') {
            return back()->with('error', 'Tanggal tersebut sudah memiliki pesanan terkonfirmasi (booked) dan tidak dapat diblokir manual.');
        }

        VendorAvailability::setStatusForDate(
            $vendor->id,
            $validated['date'],
            [
                'status' => 'blocked',
                'notes' => $validated['notes'] ?? 'Diblokir manual oleh vendor',
                'expires_at' => null,
            ]
        );

        return back()->with('success', 'Tanggal berhasil diblokir pada kalender ketersediaan.');
    }

    public function unblock(VendorAvailability $availability)
    {
        $vendor = auth()->user()->vendorProfile;
        if ($availability->vendor_profile_id !== $vendor->id) {
            abort(403);
        }

        if ($availability->status === 'booked') {
            return back()->with('error', 'Tanggal berstatus booked tidak dapat dibuka manual.');
        }

        $availability->delete();

        return back()->with('success', 'Tanggal kembali tersedia (available).');
    }
}
