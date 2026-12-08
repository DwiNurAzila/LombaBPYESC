<?php

namespace App\Http\Controllers;

use App\Enums\VendorVerificationStatus;
use App\Models\VendorProfile;
use App\Models\VendorVerificationDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminVerificationController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'pending');

        $query = VendorProfile::with([
            'user',
            'latestVerification.details.document',
            'latestVerification.reviewer',
        ]);

        if ($statusFilter !== 'all' && in_array($statusFilter, array_column(VendorVerificationStatus::cases(), 'value'), true)) {
            $query->where('verification_status', $statusFilter);
        }

        $vendors = $query->latest('updated_at')->get();

        $counts = [
            'pending' => VendorProfile::where('verification_status', VendorVerificationStatus::PENDING->value)->count(),
            'approved' => VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)->count(),
            'rejected' => VendorProfile::where('verification_status', VendorVerificationStatus::REJECTED->value)->count(),
            'unverified' => VendorProfile::where('verification_status', VendorVerificationStatus::UNVERIFIED->value)->count(),
            'all' => VendorProfile::count(),
        ];

        return view('admin.verification.index', compact('vendors', 'statusFilter', 'counts'));
    }

    public function show(VendorProfile $vendor)
    {
        $vendor->load([
            'user',
            'verifications' => fn ($q) => $q->latest(),
            'verifications.details.document',
            'verifications.reviewer',
        ]);

        return view('admin.verification.show', compact('vendor'));
    }

    public function approve(VendorProfile $vendor)
    {
        DB::transaction(function () use ($vendor) {
            $vendor->update([
                'verification_status' => VendorVerificationStatus::APPROVED,
                'rejection_reason' => null,
            ]);

            $latestVerification = $vendor->verifications()->latest()->first();
            if ($latestVerification) {
                $latestVerification->update([
                    'status' => VendorVerificationStatus::APPROVED,
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => null,
                ]);
            }
        });

        return back()->with('success', "Vendor {$vendor->brand_name} berhasil disetujui. Menu CRUD paket kini terbuka.");
    }

    public function reject(Request $request, VendorProfile $vendor)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($vendor, $validated) {
            $vendor->update([
                'verification_status' => VendorVerificationStatus::REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            $latestVerification = $vendor->verifications()->latest()->first();
            if ($latestVerification) {
                $latestVerification->update([
                    'status' => VendorVerificationStatus::REJECTED,
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => $validated['rejection_reason'],
                ]);
            }
        });

        return back()->with('success', "Pengajuan vendor {$vendor->brand_name} ditolak dengan alasan yang diberikan.");
    }

    public function viewDocument(VendorProfile $vendor, string $type)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403);
        }

        if (ctype_digit($type)) {
            $detail = VendorVerificationDetail::with('verification')->findOrFail((int) $type);
            if ($detail->verification->vendor_profile_id !== $vendor->id) {
                abort(403);
            }
            $path = $detail->file_path;
        } else {
            $path = match ($type) {
                'ktp' => $vendor->ktp_file,
                'selfie' => $vendor->selfie_ktp_file,
                'office' => $vendor->office_photo_file,
                default => null,
            };
        }

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->response($path);
    }
}
