<?php

namespace App\Http\Controllers;

use App\Enums\VendorVerificationStatus;
use App\Models\VendorProfile;
use App\Models\VendorVerification;
use App\Models\VendorVerificationDetail;
use App\Models\VerificationDocument;
use App\Services\ImageUploadService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VendorOnboardingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $vendor = VendorProfile::where('user_id', $user->id)->first() ?? VendorProfile::create([
            'user_id' => $user->id,
            'brand_name' => $user->name . ' Studio',
            'business_whatsapp' => $user->whatsapp,
            'verification_status' => VendorVerificationStatus::UNVERIFIED,
        ]);

        $documents = VerificationDocument::active()->get();
        $latestVerification = $vendor->verifications()
            ->with(['details.document', 'reviewer'])
            ->latest()
            ->first();

        return view('vendor.onboarding', compact('vendor', 'documents', 'latestVerification'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $vendor = VendorProfile::where('user_id', $user->id)->first();

        if (!$vendor) {
            $vendor = VendorProfile::create([
                'user_id' => $user->id,
                'brand_name' => $user->name . ' Studio',
                'business_whatsapp' => $user->whatsapp,
                'verification_status' => VendorVerificationStatus::UNVERIFIED,
            ]);
        }

        if ($vendor->isPending() || $vendor->isApproved()) {
            return redirect()->route('vendor.onboarding')
                ->with('error', 'Anda tidak dapat mengirim ulang dokumen saat proses verifikasi sedang berjalan atau sudah disetujui.');
        }

        $documents = VerificationDocument::active()->get();

        $rules = [
            'brand_name' => 'required|string|max:255',
            'business_whatsapp' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'nib' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:50',
            'social_media' => 'nullable|string|max:255',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_holder' => 'required|string|max:150',
            'notes' => 'nullable|string|max:500',
        ];

        $messages = [];
        foreach ($documents as $doc) {
            $allowedMimes = $this->sanitizeAllowedMimes($doc->allowed_mimes);
            $maxKb = min(max((int) $doc->max_size_kb, 2048), 5120);
            $rules["documents.{$doc->id}"] = [
                $doc->is_required ? 'required' : 'nullable',
                'file',
                "mimes:{$allowedMimes}",
                "max:{$maxKb}",
            ];
            $messages["documents.{$doc->id}.required"] = "Dokumen {$doc->name} wajib diunggah.";
            $messages["documents.{$doc->id}.mimes"] = "Dokumen {$doc->name} harus berformat PDF, JPG, atau PNG.";
            $messages["documents.{$doc->id}.max"] = "Ukuran dokumen {$doc->name} maksimal " . round($maxKb / 1024, 1) . ' MB.';
        }

        $validated = $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $vendor, $documents, $validated) {
            $verification = VendorVerification::create([
                'vendor_profile_id' => $vendor->id,
                'status' => VendorVerificationStatus::PENDING,
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => now(),
            ]);

            $legacyPaths = [];

            foreach ($documents as $doc) {
                $file = $request->file("documents.{$doc->id}");
                if (!$file) {
                    continue;
                }

                $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'pdf');
                $hashedFilename = Str::uuid()->toString() . '.' . $extension;
                $directory = "vendor_verifications/{$vendor->id}";
                $storedPath = $file->storeAs($directory, $hashedFilename, 'local');

                VendorVerificationDetail::create([
                    'vendor_verification_id' => $verification->id,
                    'verification_document_id' => $doc->id,
                    'file_path' => $storedPath,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);

                if (str_contains($doc->slug, 'ktp') && !str_contains($doc->slug, 'selfie')) {
                    $legacyPaths['ktp_file'] = $storedPath;
                } elseif (str_contains($doc->slug, 'selfie')) {
                    $legacyPaths['selfie_ktp_file'] = $storedPath;
                } elseif (str_contains($doc->slug, 'kantor') || str_contains($doc->slug, 'office')) {
                    $legacyPaths['office_photo_file'] = $storedPath;
                }
            }

            $vendor->update(array_merge([
                'brand_name' => $validated['brand_name'],
                'business_whatsapp' => $validated['business_whatsapp'],
                'address' => $validated['address'],
                'nib' => $validated['nib'] ?? $vendor->nib,
                'npwp' => $validated['npwp'] ?? $vendor->npwp,
                'social_media' => $validated['social_media'] ?? $vendor->social_media,
                'bank_name' => $validated['bank_name'],
                'bank_account_number' => $validated['bank_account_number'],
                'bank_account_holder' => $validated['bank_account_holder'],
                'verification_status' => VendorVerificationStatus::PENDING,
                'rejection_reason' => null,
            ], $legacyPaths));

            NotificationService::notifyAdmins(
                'vendor_verification_submitted',
                'Pengajuan Validasi Vendor Baru',
                "Vendor {$vendor->brand_name} baru saja mengunggah dokumen validasi perusahaan.",
                route('admin.verification.show', $vendor)
            );
        });

        return redirect()->route('vendor.onboarding')
            ->with('success', 'Dokumen validasi perusahaan berhasil diunggah. Status Anda kini Pending dan menunggu verifikasi Admin.');
    }

    public function viewOwnDocument(VendorVerificationDetail $detail)
    {
        $user = auth()->user();
        $vendor = VendorProfile::where('user_id', $user->id)->first();

        if (!$vendor || $detail->verification->vendor_profile_id !== $vendor->id) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        if (!Storage::disk('local')->exists($detail->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->response($detail->file_path);
    }

    public function updateBranding(Request $request, ImageUploadService $imageUploader)
    {
        $user = auth()->user();
        $vendor = VendorProfile::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'description' => 'nullable|string|max:2000',
            'address' => 'nullable|string|max:500',
            'social_media' => 'nullable|string|max:255',
            'logo' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'banner' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'logo.mimes' => 'Logo perusahaan harus berformat JPG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 5 MB.',
            'banner.mimes' => 'Banner profil harus berformat JPG, PNG, atau WEBP.',
            'banner.max' => 'Ukuran banner profil maksimal 5 MB.',
        ]);

        $updates = [
            'description' => $validated['description'] ?? $vendor->description,
            'address' => $validated['address'] ?? $vendor->address,
            'social_media' => $validated['social_media'] ?? $vendor->social_media,
        ];

        if ($request->hasFile('logo')) {
            $storedLogo = $imageUploader->storeWithThumbnail(
                $request->file('logo'),
                "vendors/{$vendor->id}/logo",
                'logo'
            );
            $imageUploader->deletePair($vendor->logo_path);
            $updates['logo_path'] = $storedLogo['image_path'];
        }

        if ($request->hasFile('banner')) {
            $storedBanner = $imageUploader->storeWithThumbnail(
                $request->file('banner'),
                "vendors/{$vendor->id}/banner",
                'banner'
            );
            $imageUploader->deletePair($vendor->cover_url);
            $updates['cover_url'] = $storedBanner['image_path'];
        }

        $vendor->update($updates);

        return redirect()->route('vendor.onboarding')
            ->with('success', 'Profil katalog (logo, banner, dan deskripsi perusahaan) berhasil diperbarui.');
    }

    private function sanitizeAllowedMimes(?string $mimes): string
    {
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $parts = array_filter(array_map(fn ($item) => strtolower(trim($item)), explode(',', $mimes ?? '')));
        $filtered = array_intersect($parts, $allowed);

        return !empty($filtered) ? implode(',', $filtered) : 'pdf,jpg,jpeg,png';
    }
}
