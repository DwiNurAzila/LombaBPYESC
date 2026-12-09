<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageTakedown;
use App\Models\SystemSetting;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['vendor.user', 'takedowns.admin'])->latest()->get();
        $badRatingThreshold = (float) SystemSetting::getValue('bad_rating_threshold', 2.5);

        return view('admin.packages.index', compact('packages', 'badRatingThreshold'));
    }

    public function warn(Request $request, Package $package)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        PackageTakedown::create([
            'package_id' => $package->id,
            'admin_id' => auth()->id(),
            'action_type' => 'warning',
            'reason' => $validated['reason'],
            'status' => 'active',
        ]);

        AuditService::log('package.warned', $package, null, ['reason' => $validated['reason']]);

        NotificationService::send(
            $package->vendor->user_id,
            'package_warning',
            'Peringatan Paket Layanan',
            "Paket \"{$package->name}\" mendapat peringatan: {$validated['reason']}. Anda dapat memperbaiki paket atau mengajukan banding.",
            route('vendor.packages.index')
        );

        return back()->with('success', 'Peringatan dikirim ke vendor.');
    }

    public function takedown(Request $request, Package $package)
    {
        $request->validate([
            'takedown_reason' => 'required|string|max:500',
        ]);

        $oldStatus = $package->status;

        $package->update([
            'status' => 'takedown',
            'is_taken_down' => true,
            'takedown_reason' => $request->takedown_reason,
        ]);

        PackageTakedown::create([
            'package_id' => $package->id,
            'admin_id' => auth()->id(),
            'action_type' => 'takedown',
            'reason' => $request->takedown_reason,
            'status' => 'active',
        ]);

        AuditService::log('package.takedown', $package, ['status' => $oldStatus], ['status' => 'takedown', 'reason' => $request->takedown_reason]);

        NotificationService::send(
            $package->vendor->user_id,
            'package_takedown',
            'Paket Di-Takedown Admin',
            "Paket \"{$package->name}\" di-takedown dengan alasan: {$request->takedown_reason}",
            route('vendor.packages.index')
        );

        return back()->with('success', 'Paket berhasil di-takedown.');
    }

    public function restore(Package $package)
    {
        $oldStatus = $package->status;

        $package->update([
            'status' => 'active',
            'is_taken_down' => false,
            'takedown_reason' => null,
        ]);

        PackageTakedown::create([
            'package_id' => $package->id,
            'admin_id' => auth()->id(),
            'action_type' => 'restore',
            'reason' => 'Dipulihkan oleh admin.',
            'status' => 'resolved',
        ]);

        AuditService::log('package.restored', $package, ['status' => $oldStatus], ['status' => 'active']);

        NotificationService::send(
            $package->vendor->user_id,
            'package_restored',
            'Paket Dipulihkan',
            "Paket \"{$package->name}\" telah dipulihkan dan tampil kembali di katalog.",
            route('vendor.packages.index')
        );

        return back()->with('success', 'Paket dipulihkan kembali.');
    }

    public function appeal(Request $request, Package $package)
    {
        $vendor = auth()->user()->freshVendorProfile();
        if (!$vendor || $package->vendor_id !== $vendor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'vendor_appeal' => 'required|string|max:500',
        ]);

        PackageTakedown::create([
            'package_id' => $package->id,
            'action_type' => 'appeal',
            'reason' => 'Banding dari vendor',
            'vendor_appeal' => $validated['vendor_appeal'],
            'status' => 'pending',
        ]);

        NotificationService::notifyAdmins(
            'package_appeal',
            'Banding Paket dari Vendor',
            "Vendor {$vendor->brand_name} mengajukan banding untuk paket \"{$package->name}\".",
            route('admin.packages.index')
        );

        return back()->with('success', 'Banding berhasil dikirim ke Admin.');
    }
}
