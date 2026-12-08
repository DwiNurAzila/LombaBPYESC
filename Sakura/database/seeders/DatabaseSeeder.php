<?php

namespace Database\Seeders;

use App\Enums\VendorVerificationStatus;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\VendorVerification;
use App\Models\VendorVerificationDetail;
use App\Models\VerificationDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dokumen Wajib Verifikasi (diatur admin tanpa ngoding)
        $docNib = VerificationDocument::updateOrCreate(
            ['slug' => 'nib'],
            [
                'name' => 'NIB (Nomor Induk Berusaha)',
                'description' => 'Unggah salinan NIB resmi usaha Anda (PDF/JPG/PNG).',
                'is_required' => true,
                'is_active' => true,
                'allowed_mimes' => 'pdf,jpg,jpeg,png',
                'max_size_kb' => 5120,
                'sort_order' => 1,
            ]
        );

        $docKtp = VerificationDocument::updateOrCreate(
            ['slug' => 'ktp_pemilik'],
            [
                'name' => 'KTP Pemilik',
                'description' => 'Unggah foto KTP penanggung jawab / pemilik perusahaan.',
                'is_required' => true,
                'is_active' => true,
                'allowed_mimes' => 'pdf,jpg,jpeg,png',
                'max_size_kb' => 5120,
                'sort_order' => 2,
            ]
        );

        VerificationDocument::updateOrCreate(
            ['slug' => 'selfie_ktp'],
            [
                'name' => 'Selfie Memegang e-KTP',
                'description' => 'Opsional: Foto diri memegang KTP asli untuk verifikasi tambahan.',
                'is_required' => false,
                'is_active' => true,
                'allowed_mimes' => 'pdf,jpg,jpeg,png',
                'max_size_kb' => 5120,
                'sort_order' => 3,
            ]
        );

        VerificationDocument::updateOrCreate(
            ['slug' => 'foto_kantor'],
            [
                'name' => 'Foto Kantor / Studio',
                'description' => 'Opsional: Foto tampak depan kantor atau studio wedding organizer.',
                'is_required' => false,
                'is_active' => true,
                'allowed_mimes' => 'pdf,jpg,jpeg,png',
                'max_size_kb' => 5120,
                'sort_order' => 4,
            ]
        );

        // 2. Akun Admin (dibuat lewat seeder, bukan registrasi publik)
        $admin = User::updateOrCreate(
            ['email' => 'admin@sakura.test'],
            [
                'name' => 'Admin Sakura',
                'whatsapp' => '081100000001',
                'password' => 'password123',
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 3. Akun Vendor Approved + 3 Paket
        $vendorApprovedUser = User::updateOrCreate(
            ['email' => 'vendor.approved@sakura.test'],
            [
                'name' => 'Raden Ayu Larasati',
                'position' => 'Owner',
                'whatsapp' => '081200000002',
                'password' => 'password123',
                'role' => 'vendor',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $vendorApprovedProfile = VendorProfile::updateOrCreate(
            ['user_id' => $vendorApprovedUser->id],
            [
                'brand_name' => 'Sekar Jagad Wedding Organizer',
                'address' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
                'description' => 'Wedding organizer profesional spesialis pernikahan adat Jawa & modern intimate.',
                'business_whatsapp' => '081200000002',
                'nib' => '9120102938475',
                'npwp' => '09.123.456.7-542.000',
                'social_media' => '@sekarjagad.wo',
                'bank_name' => 'BCA',
                'bank_account_number' => '8877665544',
                'bank_account_holder' => 'PT Sekar Jagad Abadi',
                'verification_status' => VendorVerificationStatus::APPROVED,
                'rejection_reason' => null,
            ]
        );

        if ($vendorApprovedProfile->verifications()->count() === 0) {
            $approvedVerification = VendorVerification::create([
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'status' => VendorVerificationStatus::APPROVED,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(2),
                'submitted_at' => now()->subDays(3),
            ]);

            foreach ([$docNib, $docKtp] as $doc) {
                $path = $this->createDemoPrivateDocument($vendorApprovedProfile->id, $doc->slug);
                VendorVerificationDetail::create([
                    'vendor_verification_id' => $approvedVerification->id,
                    'verification_document_id' => $doc->id,
                    'file_path' => $path,
                    'original_name' => "{$doc->slug}_sekar_jagad.pdf",
                    'mime_type' => 'application/pdf',
                    'file_size' => 1024,
                ]);
            }
        }

        $demoPackages = [
            [
                'name' => 'Paket Intimate Akad & Syukuran',
                'description' => 'Pendampingan penuh acara akad nikah intimate dengan tim profesional dan dekorasi elegan.',
                'base_price' => 25000000,
                'guest_capacity' => 100,
                'duration_hours' => 6,
                'location' => 'Yogyakarta',
                'has_catering' => true,
                'has_decoration' => true,
                'has_documentation' => true,
            ],
            [
                'name' => 'Paket Royal Nusantara Ballroom',
                'description' => 'Paket resepsi lengkap untuk tamu besar termasuk koordinasi kru, dekorasi pelaminan, dan dokumentasi.',
                'base_price' => 65000000,
                'guest_capacity' => 500,
                'duration_hours' => 10,
                'location' => 'Jakarta Selatan',
                'has_catering' => true,
                'has_decoration' => true,
                'has_documentation' => true,
            ],
            [
                'name' => 'Paket Garden Serenity',
                'description' => 'Konsep outdoor garden party dengan tata pencahayaan hangat dan manajemen acara menyeluruh.',
                'base_price' => 42000000,
                'guest_capacity' => 250,
                'duration_hours' => 8,
                'location' => 'Bandung',
                'has_catering' => false,
                'has_decoration' => true,
                'has_documentation' => true,
            ],
        ];

        $firstPackage = null;
        foreach ($demoPackages as $pkgData) {
            $package = Package::updateOrCreate(
                ['vendor_id' => $vendorApprovedProfile->id, 'name' => $pkgData['name']],
                $pkgData
            );
            $firstPackage ??= $package;
        }

        // 4. Akun Vendor Pending + Sudah Unggah Dokumen (untuk demo admin memverifikasi)
        $vendorPendingUser = User::updateOrCreate(
            ['email' => 'vendor.pending@sakura.test'],
            [
                'name' => 'Bima Pratama',
                'position' => 'Director',
                'whatsapp' => '081300000003',
                'password' => 'password123',
                'role' => 'vendor',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $vendorPendingProfile = VendorProfile::updateOrCreate(
            ['user_id' => $vendorPendingUser->id],
            [
                'brand_name' => 'Puspita Atelier & WO',
                'address' => 'Jl. Dago Pakar No. 18, Bandung',
                'description' => 'Atelier dekorasi dan wedding planner untuk acara berkonsep klasik.',
                'business_whatsapp' => '081300000003',
                'nib' => '8120394857123',
                'npwp' => '08.765.432.1-421.000',
                'social_media' => '@puspita.atelier',
                'bank_name' => 'Mandiri',
                'bank_account_number' => '131000998877',
                'bank_account_holder' => 'Bima Pratama',
                'verification_status' => VendorVerificationStatus::PENDING,
                'rejection_reason' => null,
            ]
        );

        if ($vendorPendingProfile->verifications()->count() === 0) {
            $pendingVerification = VendorVerification::create([
                'vendor_profile_id' => $vendorPendingProfile->id,
                'status' => VendorVerificationStatus::PENDING,
                'submitted_at' => now()->subHours(2),
            ]);

            foreach ([$docNib, $docKtp] as $doc) {
                $path = $this->createDemoPrivateDocument($vendorPendingProfile->id, $doc->slug);
                VendorVerificationDetail::create([
                    'vendor_verification_id' => $pendingVerification->id,
                    'verification_document_id' => $doc->id,
                    'file_path' => $path,
                    'original_name' => "{$doc->slug}_puspita.pdf",
                    'mime_type' => 'application/pdf',
                    'file_size' => 1024,
                ]);
            }
        }

        // 5. Akun Pelanggan Aktif
        $pelanggan = User::updateOrCreate(
            ['email' => 'pelanggan@sakura.test'],
            [
                'name' => 'Andini & Raditya',
                'couple_name' => 'Andini & Raditya',
                'event_date' => '2026',
                'whatsapp' => '081400000004',
                'password' => 'password123',
                'role' => 'pelanggan',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        if ($firstPackage && Booking::where('user_id', $pelanggan->id)->count() === 0) {
            Booking::create([
                'user_id' => $pelanggan->id,
                'package_id' => $firstPackage->id,
                'booking_date' => now()->addMonths(3)->toDateString(),
                'status' => 'confirmed',
                'total_price' => $firstPackage->base_price,
            ]);
        }
    }

    private function createDemoPrivateDocument(int $vendorProfileId, string $slug): string
    {
        $filename = Str::uuid()->toString() . '.pdf';
        $path = "vendor_verifications/{$vendorProfileId}/{$filename}";

        if (!Storage::disk('local')->exists($path)) {
            $minimalPdf = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
            Storage::disk('local')->put($path, $minimalPdf);
        }

        return $path;
    }
}
