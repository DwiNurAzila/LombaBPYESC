<?php

namespace Database\Seeders;

use App\Enums\TransactionStatus;
use App\Enums\VendorVerificationStatus;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Contract;
use App\Models\Documentation;
use App\Models\Inspiration;
use App\Models\Invoice;
use App\Models\OrderSchedule;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\Plan;
use App\Models\Review;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\TransactionQuote;
use App\Models\User;
use App\Models\VendorPortfolio;
use App\Models\VendorProfile;
use App\Models\VendorVerification;
use App\Models\VendorVerificationDetail;
use App\Models\VerificationDocument;
use App\Services\ImageUploadService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dokumen Wajib Verifikasi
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

        // 2. Kategori Paket
        $catIntimate = PackageCategory::updateOrCreate(['slug' => 'intimate-akad'], ['name' => 'Intimate & Akad', 'description' => 'Paket pernikahan sakral berskala intim.']);
        $catBallroom = PackageCategory::updateOrCreate(['slug' => 'royal-ballroom'], ['name' => 'Royal Ballroom', 'description' => 'Paket resepsi mewah di ballroom hotel/gedung.']);
        $catGarden = PackageCategory::updateOrCreate(['slug' => 'outdoor-garden'], ['name' => 'Outdoor Garden', 'description' => 'Paket pesta pernikahan berkonsep taman terbuka.']);

        // 3. Akun Admin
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

        // 4. Akun Vendor Approved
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

        $logoPath = $this->createDemoPublicImage('vendors/demo_logo.png', 'SJ WO');

        $vendorApprovedProfile = VendorProfile::updateOrCreate(
            ['user_id' => $vendorApprovedUser->id],
            [
                'brand_name' => 'Sekar Jagad Wedding Organizer',
                'address' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
                'description' => 'Wedding organizer profesional spesialis pernikahan adat Jawa & modern intimate.',
                'logo_path' => $logoPath,
                'cover_url' => null,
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
                'package_category_id' => $catIntimate->id,
                'name' => 'Paket Intimate Akad & Syukuran',
                'description' => 'Pendampingan penuh acara akad nikah intimate dengan tim profesional, dekorasi bunga segar, dan dokumentasi.',
                'base_price' => 25000000,
                'guest_capacity' => 100,
                'capacity_min' => 60,
                'capacity_max' => 120,
                'duration_hours' => 6,
                'location' => 'Yogyakarta',
                'venue_type' => 'indoor',
                'status' => 'active',
                'has_catering' => true,
                'has_decoration' => true,
                'has_documentation' => true,
                'image_key' => 'intimate',
            ],
            [
                'package_category_id' => $catBallroom->id,
                'name' => 'Paket Royal Nusantara Ballroom',
                'description' => 'Paket resepsi lengkap untuk tamu besar termasuk koordinasi kru, dekorasi pelaminan megah, katering, dan sinematografi.',
                'base_price' => 65000000,
                'guest_capacity' => 500,
                'capacity_min' => 300,
                'capacity_max' => 600,
                'duration_hours' => 10,
                'location' => 'Jakarta Selatan',
                'venue_type' => 'indoor',
                'status' => 'active',
                'has_catering' => true,
                'has_decoration' => true,
                'has_documentation' => true,
                'image_key' => 'ballroom',
            ],
            [
                'package_category_id' => $catGarden->id,
                'name' => 'Paket Garden Serenity',
                'description' => 'Konsep outdoor garden party dengan tata pencahayaan hangat, pergola bunga, dan manajemen acara menyeluruh.',
                'base_price' => 42000000,
                'guest_capacity' => 250,
                'capacity_min' => 150,
                'capacity_max' => 300,
                'duration_hours' => 8,
                'location' => 'Bandung',
                'venue_type' => 'outdoor',
                'status' => 'active',
                'has_catering' => false,
                'has_decoration' => true,
                'has_documentation' => true,
                'image_key' => 'garden',
            ],
        ];

        $uploader = app(ImageUploadService::class);
        $firstPackage = null;
        foreach ($demoPackages as $pkgData) {
            $imageKey = $pkgData['image_key'];
            unset($pkgData['image_key']);

            $package = Package::updateOrCreate(
                ['vendor_id' => $vendorApprovedProfile->id, 'name' => $pkgData['name']],
                $pkgData
            );
            $firstPackage ??= $package;

            if ($package->images()->count() === 0) {
                $imgPath = $this->createDemoPublicImage(
                    "packages/demo_{$imageKey}_cover.png",
                    $package->name
                );
                $thumbPath = $uploader->ensureThumbnailForStoredImage(
                    $imgPath,
                    "packages/thumbs/demo_{$imageKey}_cover.png"
                );

                $package->images()->create([
                    'image_path' => $imgPath,
                    'thumbnail_url' => $thumbPath,
                    'caption' => 'Tampak Utama ' . $package->name,
                    'is_cover' => true,
                    'sort_order' => 0,
                ]);
                $package->galleries()->create([
                    'file_path' => $imgPath,
                    'type' => 'image',
                ]);
            }

            if ($package->facilities()->count() === 0) {
                $package->facilities()->create(['name' => 'Tim Wedding Organizer', 'detail' => '6 Kru Profesional', 'sort_order' => 1]);
                $package->facilities()->create(['name' => 'Dekorasi & Tata Cahaya', 'detail' => 'Bunga Segar Pilihan', 'sort_order' => 2]);
            }

            $this->seedCostBreakdowns($package);

            if ($package->timelines()->count() === 0) {
                $package->timelines()->create(['phase_title' => 'H-30', 'activity' => 'Technical meeting & finalisasi rundown dengan vendor.', 'sort_order' => 1]);
                $package->timelines()->create(['phase_title' => 'Hari-H', 'activity' => 'Koordinasi penuh akad, resepsi, dan dokumentasi.', 'sort_order' => 2]);
            }
        }

        // 4a. Vendor approved tambahan: variasi kota, harga, kapasitas, dan rating untuk rekomendasi kalkulator.
        $additionalVendors = [
            [
                'email' => 'vendor.aksara@sakura.test',
                'name' => 'Nadia Prameswari',
                'brand_name' => 'Aksara Wedding Story',
                'address' => 'Jl. Senopati No. 21, Jakarta Selatan',
                'description' => 'Wedding organizer modern spesialis ballroom dan city wedding di Jakarta.',
                'whatsapp' => '081500000005',
                'rating' => 4.6,
                'review_count' => 12,
                'packages' => [
                    [
                        'package_category_id' => $catBallroom->id,
                        'name' => 'Paket Grand Ballroom Jakarta',
                        'description' => 'Resepsi ballroom mewah untuk hingga 800 tamu dengan katering prasmanan dan dekorasi kristal.',
                        'base_price' => 120000000,
                        'guest_capacity' => 800,
                        'capacity_min' => 500,
                        'capacity_max' => 900,
                        'duration_hours' => 10,
                        'location' => 'Jakarta Selatan',
                        'venue_type' => 'indoor',
                        'status' => 'active',
                        'has_catering' => true,
                        'has_decoration' => true,
                        'has_documentation' => true,
                    ],
                    [
                        'package_category_id' => $catBallroom->id,
                        'name' => 'Paket Jakarta Convention Indoor',
                        'description' => 'Paket indoor serbaguna untuk 250-450 tamu dengan koordinasi acara penuh dan dokumentasi.',
                        'base_price' => 90000000,
                        'guest_capacity' => 450,
                        'capacity_min' => 250,
                        'capacity_max' => 450,
                        'duration_hours' => 9,
                        'location' => 'Jakarta Selatan',
                        'venue_type' => 'indoor',
                        'status' => 'active',
                        'has_catering' => true,
                        'has_decoration' => true,
                        'has_documentation' => true,
                    ],
                    [
                        'package_category_id' => $catGarden->id,
                        'name' => 'Paket Modern Outdoor Jakarta',
                        'description' => 'Garden party modern dengan pergola, string lights, dan live music untuk 250-450 tamu.',
                        'base_price' => 80000000,
                        'guest_capacity' => 450,
                        'capacity_min' => 250,
                        'capacity_max' => 450,
                        'duration_hours' => 8,
                        'location' => 'Jakarta Selatan',
                        'venue_type' => 'outdoor',
                        'status' => 'active',
                        'has_catering' => true,
                        'has_decoration' => true,
                        'has_documentation' => false,
                    ],
                ],
            ],
            [
                'email' => 'vendor.bumi@sakura.test',
                'name' => 'Raka Wibisono',
                'brand_name' => 'Bumi Lestari Event',
                'address' => 'Jl. Cihampelas No. 88, Bandung',
                'description' => 'Vendor baru yang fokus pada acara intimate dan garden party di Bandung.',
                'whatsapp' => '081600000006',
                'rating' => 0,
                'review_count' => 0,
                'packages' => [
                    [
                        'package_category_id' => $catBallroom->id,
                        'name' => 'Paket Bandung Indoor Baru',
                        'description' => 'Paket indoor hemat untuk 200-400 tamu dengan dekorasi hangat dan koordinasi hari-H.',
                        'base_price' => 80000000,
                        'guest_capacity' => 400,
                        'capacity_min' => 200,
                        'capacity_max' => 400,
                        'duration_hours' => 8,
                        'location' => 'Bandung',
                        'venue_type' => 'indoor',
                        'status' => 'active',
                        'has_catering' => true,
                        'has_decoration' => true,
                        'has_documentation' => false,
                    ],
                    [
                        'package_category_id' => $catGarden->id,
                        'name' => 'Paket Bandung Garden Baru',
                        'description' => 'Garden party intimate 150-300 tamu dengan dekorasi bunga segar dan dokumentasi.',
                        'base_price' => 35000000,
                        'guest_capacity' => 300,
                        'capacity_min' => 150,
                        'capacity_max' => 300,
                        'duration_hours' => 7,
                        'location' => 'Bandung',
                        'venue_type' => 'outdoor',
                        'status' => 'active',
                        'has_catering' => false,
                        'has_decoration' => true,
                        'has_documentation' => true,
                    ],
                ],
            ],
        ];

        $uploader = app(ImageUploadService::class);

        foreach ($additionalVendors as $vendorData) {
            $vendorUser = User::updateOrCreate(
                ['email' => $vendorData['email']],
                [
                    'name' => $vendorData['name'],
                    'position' => 'Owner',
                    'whatsapp' => $vendorData['whatsapp'],
                    'password' => 'password123',
                    'role' => 'vendor',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            $vendorSlug = Str::slug($vendorData['brand_name']);
            $vendorLogoPath = $this->createDemoPublicImage("vendors/demo_{$vendorSlug}_logo.png", $vendorData['brand_name']);

            $profile = VendorProfile::updateOrCreate(
                ['user_id' => $vendorUser->id],
                [
                    'brand_name' => $vendorData['brand_name'],
                    'address' => $vendorData['address'],
                    'description' => $vendorData['description'],
                    'logo_path' => $vendorLogoPath,
                    'cover_url' => null,
                    'business_whatsapp' => $vendorData['whatsapp'],
                    'rating' => $vendorData['rating'],
                    'review_count' => $vendorData['review_count'],
                    'verification_status' => VendorVerificationStatus::APPROVED,
                    'rejection_reason' => null,
                ]
            );

            foreach ($vendorData['packages'] as $pkgData) {
                $package = Package::updateOrCreate(
                    ['vendor_id' => $profile->id, 'name' => $pkgData['name']],
                    $pkgData
                );

                $slug = Str::slug($pkgData['name']);

                if ($package->images()->count() === 0) {
                    $imgPath = $this->createDemoPublicImage("packages/demo_{$slug}_cover.png", $pkgData['name']);
                    $thumbPath = $uploader->ensureThumbnailForStoredImage(
                        $imgPath,
                        "packages/thumbs/demo_{$slug}_cover.png"
                    );

                    $package->images()->create([
                        'image_path' => $imgPath,
                        'thumbnail_url' => $thumbPath,
                        'caption' => 'Tampak Utama ' . $pkgData['name'],
                        'is_cover' => true,
                        'sort_order' => 0,
                    ]);
                }

                if ($package->facilities()->count() === 0) {
                    $package->facilities()->create(['name' => 'Tim Wedding Organizer', 'detail' => '6 Kru Profesional', 'sort_order' => 1]);
                    $package->facilities()->create(['name' => 'Dekorasi & Tata Cahaya', 'detail' => 'Bunga Segar Pilihan', 'sort_order' => 2]);
                }

                $this->seedCostBreakdowns($package);

                if ($package->timelines()->count() === 0) {
                    $package->timelines()->create(['phase_title' => 'H-30', 'activity' => 'Technical meeting & finalisasi rundown dengan vendor.', 'sort_order' => 1]);
                    $package->timelines()->create(['phase_title' => 'Hari-H', 'activity' => 'Koordinasi penuh acara dan dokumentasi.', 'sort_order' => 2]);
                }
            }
        }

        // 4b. Demo Portofolio Vendor Approved (2 Album, 5 Foto/Album)
        $demoPortfolios = [
            [
                'key' => 'jawa_yogya',
                'title' => 'Pernikahan Adat Jawa Klasik - Yogyakarta',
                'description' => 'Prosesi panggih dan resepsi sakral dengan dekorasi gebyok ukir jati, melati segar, dan pencahayaan hangat.',
                'event_date' => now()->subMonths(2)->toDateString(),
                'venue_type' => 'indoor',
                'city' => 'Yogyakarta',
                'package_id' => $firstPackage?->id,
                'captions' => [
                    'Dekorasi Pelaminan Gebyok Klasik',
                    'Prosesi Akad Nikah Khidmat',
                    'Momen Sungkeman Pengantin',
                    'Penataan Meja Jamuan VIP',
                    'Foto Keluarga & Tamu Undangan',
                ],
            ],
            [
                'key' => 'garden_bandung',
                'title' => 'Resepsi Garden Pastel Intimate - Bandung',
                'description' => 'Perayaan senja di taman terbuka dengan pergola bunga pastel, lampu gantung hangat, dan jamuan intimate.',
                'event_date' => now()->subMonth()->toDateString(),
                'venue_type' => 'outdoor',
                'city' => 'Bandung',
                'package_id' => null,
                'captions' => [
                    'Pergola Bunga Pastel di Taman',
                    'Aisle Masuk Pengantin Outdoor',
                    'Suasana Senja & String Lights',
                    'First Dance di Area Taman',
                    'Dokumentasi Sunset Pengantin',
                ],
            ],
        ];

        foreach ($demoPortfolios as $albumData) {
            $album = VendorPortfolio::updateOrCreate(
                ['vendor_id' => $vendorApprovedProfile->id, 'title' => $albumData['title']],
                [
                    'description' => $albumData['description'],
                    'event_date' => $albumData['event_date'],
                    'venue_type' => $albumData['venue_type'],
                    'city' => $albumData['city'],
                    'package_id' => $albumData['package_id'],
                    'status' => 'visible',
                ]
            );

            if ($album->images()->count() === 0) {
                $caption = $albumData['captions'][0] ?? $albumData['title'];
                $imgPath = $this->createDemoPublicImage(
                    "portfolios/demo_{$albumData['key']}_0.png",
                    $albumData['title']
                );
                $thumbPath = $uploader->ensureThumbnailForStoredImage(
                    $imgPath,
                    "portfolios/thumbs/demo_{$albumData['key']}_0.png"
                );

                $album->images()->create([
                    'image_url' => $imgPath,
                    'thumbnail_url' => $thumbPath,
                    'caption' => $caption,
                    'is_cover' => true,
                    'order_index' => 0,
                ]);
            }
        }

        // 5. Akun Vendor Pending + Sudah Unggah Dokumen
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

        // 6. Akun Pelanggan Aktif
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

        $this->createDemoPublicImage('documentations/demo_hari_h.png', 'Dokumentasi Hari-H Sakura');

        // 7. Satu Transaksi Contoh yang Sudah Completed (Riwayat + Dokumentasi + Review + Balasan)
        if ($firstPackage && Transaction::where('transaction_code', 'TRX-DEMO-COMPLETED')->doesntExist()) {
            $pastDate = now()->subDays(14)->toDateString();

            $consultation = Consultation::create([
                'user_id' => $pelanggan->id,
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'package_id' => $firstPackage->id,
                'event_date' => $pastDate,
                'initial_message' => 'Halo, kami ingin konsultasi untuk akad nikah intimate 100 tamu.',
                'status' => 'accepted',
                'media_type' => 'chat',
                'responded_at' => now()->subDays(45),
                'expires_at' => now()->subDays(44),
            ]);

            $consultation->messages()->create(['sender_id' => $pelanggan->id, 'body' => 'Halo, kami ingin konsultasi untuk akad nikah intimate 100 tamu.']);
            $consultation->messages()->create(['sender_id' => $vendorApprovedUser->id, 'body' => 'Halo Kak Andini & Raditya, siap! Rincian biaya segera kami kirimkan.']);

            $trx = Transaction::create([
                'transaction_code' => 'TRX-DEMO-COMPLETED',
                'consultation_id' => $consultation->id,
                'user_id' => $pelanggan->id,
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'package_id' => $firstPackage->id,
                'event_date' => $pastDate,
                'status' => TransactionStatus::COMPLETED,
                'total_amount' => 25000000,
                'completed_at' => now()->subDays(10),
            ]);

            $quote = TransactionQuote::create([
                'transaction_id' => $trx->id,
                'version' => 1,
                'status' => 'approved',
                'total_amount' => 25000000,
                'dp_percentage' => 30,
                'dp_due_date' => now()->subDays(30)->toDateString(),
                'final_due_date' => now()->subDays(12)->toDateString(),
                'notes' => 'Sudah termasuk koordinator hari-H dan dekorasi akad.',
                'approved_at' => now()->subDays(35),
            ]);

            $quote->items()->create(['item_name' => 'Jasa Wedding Organizer Intimate', 'quantity' => 1, 'unit_price' => 10000000, 'subtotal' => 10000000, 'sort_order' => 0]);
            $quote->items()->create(['item_name' => 'Dekorasi & Dokumentasi Akad', 'quantity' => 1, 'unit_price' => 15000000, 'subtotal' => 15000000, 'sort_order' => 1]);

            $dpSchedule = PaymentSchedule::create([
                'transaction_id' => $trx->id,
                'transaction_quote_id' => $quote->id,
                'term_name' => 'DP (30%)',
                'term_type' => 'dp',
                'amount' => 7500000,
                'due_date' => now()->subDays(30)->toDateString(),
                'status' => 'paid',
                'sort_order' => 1,
            ]);

            $finalSchedule = PaymentSchedule::create([
                'transaction_id' => $trx->id,
                'transaction_quote_id' => $quote->id,
                'term_name' => 'Pelunasan (70%)',
                'term_type' => 'final',
                'amount' => 17500000,
                'due_date' => now()->subDays(12)->toDateString(),
                'status' => 'paid',
                'sort_order' => 2,
            ]);

            $proofPath = $this->createDemoPrivateDocument($vendorApprovedProfile->id, 'proof_demo');
            Payment::create([
                'transaction_id' => $trx->id,
                'payment_schedule_id' => $dpSchedule->id,
                'user_id' => $pelanggan->id,
                'amount' => 7500000,
                'payment_method' => 'Transfer Bank',
                'sender_bank_name' => 'BCA',
                'sender_account_name' => 'Raditya Putra',
                'proof_path' => $proofPath,
                'status' => 'accepted',
                'confirmed_by' => $vendorApprovedUser->id,
                'confirmed_at' => now()->subDays(29),
            ]);

            Payment::create([
                'transaction_id' => $trx->id,
                'payment_schedule_id' => $finalSchedule->id,
                'user_id' => $pelanggan->id,
                'amount' => 17500000,
                'payment_method' => 'Transfer Bank',
                'sender_bank_name' => 'BCA',
                'sender_account_name' => 'Raditya Putra',
                'proof_path' => $proofPath,
                'status' => 'accepted',
                'confirmed_by' => $vendorApprovedUser->id,
                'confirmed_at' => now()->subDays(10),
            ]);

            OrderSchedule::create([
                'transaction_id' => $trx->id,
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'event_date' => $pastDate,
                'status' => 'completed',
                'event_done_at' => now()->subDays(13),
            ]);

            $docImgPath = $this->createDemoPublicImage('documentations/demo_hari_h.png', 'Dokumentasi Hari-H Sakura');
            Documentation::create([
                'transaction_id' => $trx->id,
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'image_path' => $docImgPath,
                'caption' => 'Prosesi Akad Nikah berjalan khidmat dan lancar.',
                'taken_at' => now()->subDays(14),
            ]);

            Review::create([
                'transaction_id' => $trx->id,
                'user_id' => $pelanggan->id,
                'vendor_profile_id' => $vendorApprovedProfile->id,
                'rating' => 5,
                'comment' => 'Tim Sekar Jagad sangat rapi, tepat waktu, dan transparan sejak awal konsultasi!',
                'vendor_reply' => 'Terima kasih banyak Kak Andini & Raditya! Semoga menjadi keluarga yang sakinah mawaddah warahmah.',
                'replied_at' => now()->subDays(9),
            ]);

            $vendorApprovedProfile->recalculateRating();
        }

        // Pastikan TRX-DEMO-COMPLETED selalu punya Invoice & Contract jika belum ada
        $demoTrx = Transaction::where('transaction_code', 'TRX-DEMO-COMPLETED')->first();
        if ($demoTrx && $demoTrx->invoices()->count() === 0) {
            foreach ($demoTrx->paymentSchedules as $idx => $sched) {
                Invoice::create([
                    'invoice_number' => 'INV-TRX-DEMO-COMPLETED-' . ($idx + 1),
                    'transaction_id' => $demoTrx->id,
                    'payment_schedule_id' => $sched->id,
                    'amount' => $sched->amount,
                    'due_date' => $sched->due_date,
                    'status' => $sched->status,
                    'issued_at' => $demoTrx->created_at,
                ]);
            }
        }
        if ($demoTrx && !$demoTrx->contract && $demoTrx->latestQuote) {
            Contract::create([
                'contract_number' => 'CTR-TRX-DEMO-COMPLETED',
                'transaction_id' => $demoTrx->id,
                'transaction_quote_id' => $demoTrx->latestQuote->id,
                'terms_snapshot' => "Rincian Biaya v1 (Total Rp 25.000.000):\n- Jasa Wedding Organizer Intimate\n- Dekorasi & Dokumentasi Akad",
                'customer_signed_name' => $pelanggan->name,
                'customer_signed_at' => $demoTrx->latestQuote->approved_at ?? now(),
                'vendor_signed_name' => $vendorApprovedProfile->brand_name,
                'vendor_signed_at' => $demoTrx->latestQuote->created_at ?? now(),
            ]);
        }

        // 8. Pengaturan Sistem Default (P3)
        $defaultSettings = [
            'min_dp_percentage' => ['20', 'Minimum persentase DP (%)'],
            'bad_rating_threshold' => ['2.5', 'Batas rating buruk vendor'],
            'held_expiry_days' => ['7', 'Durasi held kalender vendor (hari)'],
            'vendor_response_hours' => ['48', 'Batas waktu respons konsultasi vendor (jam)'],
            'grace_period_days' => ['3', 'Masa tenggang overdue pembayaran (hari)'],
            'two_way_completion_required' => ['0', 'Wajib konfirmasi selesai 2 arah sebelum review'],
            'free_package_quota' => ['5', 'Kuota paket aktif gratis untuk vendor'],
        ];
        foreach ($defaultSettings as $key => [$val, $label]) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $val, 'label' => $label]);
        }

        // 9. Paket Langganan / Monetisasi (P3)
        Plan::updateOrCreate(['slug' => 'pelanggan-free'], [
            'name' => 'Pengantin Free',
            'target_role' => 'pelanggan',
            'price' => 0,
            'calculator_limit' => 5,
            'features_summary' => 'Kalkulator 5x/bulan, pembanding dasar, akses katalog & konsultasi.',
            'is_active' => true,
        ]);
        Plan::updateOrCreate(['slug' => 'pelanggan-plus'], [
            'name' => 'Pengantin Plus',
            'target_role' => 'pelanggan',
            'price' => 99000,
            'calculator_limit' => null,
            'features_summary' => 'Simulasi kalkulator tak terbatas, export PDF penuh & rekomendasi lengkap.',
            'is_active' => true,
        ]);
        Plan::updateOrCreate(['slug' => 'vendor-free'], [
            'name' => 'Mitra Dasar',
            'target_role' => 'vendor',
            'price' => 0,
            'package_quota' => 5,
            'features_summary' => 'Maksimal 5 paket aktif, fitur konsultasi & manajemen jadwal.',
            'is_active' => true,
        ]);
        Plan::updateOrCreate(['slug' => 'vendor-pro'], [
            'name' => 'Mitra Pro',
            'target_role' => 'vendor',
            'price' => 299000,
            'package_quota' => 50,
            'features_summary' => 'Hingga 50 paket aktif, prioritas katalog & lencana Mitra Pro.',
            'is_active' => true,
        ]);

        // 10. Galeri Inspirasi Demo (P1 + Color Palette)
        $demoInspirations = [
            [
                'slug' => 'jawa-klasik-elegan',
                'title' => 'Siraman & Jawa Klasik Berpadu Wangi Melati',
                'theme' => 'Tradisional Klasik',
                'category_label' => 'TRADISI KERATON MATARAM',
                'origin_label' => 'Yogyakarta & Solo',
                'palette_name' => 'Earthy Warm Brown & Terracotta',
                'color_palette' => ['#6F533D', '#A76D52', '#E5CBB8'],
                'curator_name' => 'Sekar Jagad Wedding Organizer',
                'estimated_budget' => 'Rp 15jt - 24jt',
                'info_highlights' => [
                    ['label' => 'DURASI RITUAL', 'value' => '± 90 Menit'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'H-1 Pagi / Siang'],
                    ['label' => 'AREA PROSESI', 'value' => 'Kediaman / Pendopo'],
                    ['label' => 'PINISEPUH', 'value' => '7 Penyiram Terpilih'],
                ],
                'ritual_steps' => [
                    [
                        'phase_label' => 'TAHAP AWAL • 15 MENIT',
                        'title' => 'Sungkeman Nyuwun Pangestu',
                        'description' => 'Calon pengantin bersujud memohon ampunan dan restu tulus di hadapan ayahanda, ibunda, serta eyang pinisepuh diiringi alunan gending Jawa yang syahdu.',
                        'meaning' => 'Membuka kelapangan restu batin kedua orang tua sebagai pondasi utama kelanggengan rumah tangga.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'PENYATUAN TIRTA • 10 MENIT',
                        'title' => 'Racikan Tirta Perwitasari',
                        'description' => 'Pencampuran air suci yang diambil dari tujuh sumber mata air murni dengan kembang setaman sritaman ke dalam bejana bokor kencana kuningan.',
                        'meaning' => 'Simbol angka pitu (pitulungan), memohon pertolongan Tuhan Yang Maha Pengasih sepanjang hayat.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'INTI UPACARA • 35 MENIT',
                        'title' => 'Prosesi Siraman Sakral',
                        'description' => 'Guyuran air suci diawali oleh ayahanda tercinta, disusul ibunda, kemudian dilanjutkan oleh tujuh pinisepuh terpilih yang rukun perkawinannya.',
                        'meaning' => 'Guyuran terakhir diakhiri dengan pembilasan suci menggunakan air kendi kencana.',
                        'is_highlighted' => true,
                    ],
                    [
                        'phase_label' => 'SIMBOL PAMOR • 10 MENIT',
                        'title' => 'Pecah Kendi Pratolo',
                        'description' => 'Ayahanda bersama ibunda mengucurkan air dari moncong kendi, lalu menjatuhkan kendi tanah liat hingga pecah seraya berucap: "Wis pecah pamore".',
                        'meaning' => 'Terbukanya pesona, keanggunan, serta kedewasaan calon pengantin menjelang pelaminan.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'UNGKAPAN KASIH • 10 MENIT',
                        'title' => 'Bopongan / Gendongan',
                        'description' => 'Ayahanda membimbing calon pengantin menuju kamar rias dengan diiringi ibunda yang membawakan kain mori putih serta handuk wangi pembilas raga.',
                        'meaning' => 'Tanggung jawab asuh orang tua yang segera dipindahtangankan kepada calon imam hidupnya.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'GUYUB RUKUN • 15 MENIT',
                        'title' => 'Dodol Dawet & Dulangan',
                        'description' => 'Kedua orang tua berjualan dawet manis kepada para tamu kerabat yang membeli menggunakan kreweng, disusul menyuapi calon pengantin untuk terakhir kalinya.',
                        'meaning' => 'Guyub rukunnya sanak keluarga, manisnya silaturahmi, serta kelapangan rezeki pengantin.',
                        'is_highlighted' => false,
                    ],
                ],
                'equipment_items' => [
                    [
                        'title' => 'Bokor Kencana & Gayung Batok',
                        'description' => 'Bejana logam tembaga kuningan berukir klasik Mataraman serta gayung batok kelapa bersalut ronce janur wangi.',
                        'status_label' => 'TERSEDIA PAKET',
                    ],
                    [
                        'title' => '7 Lembar Kain & Mori Putih',
                        'description' => 'Alas duduk bertingkat: klasa pandan wangi, godhong kluwih, dlingo bengle, kain mori putih suci & 7 helai jarik motif sidomukti.',
                        'status_label' => 'HIGIENIS & BARU',
                    ],
                    [
                        'title' => 'Kembang Sritaman & Ronce Melati',
                        'description' => 'Kuntum melati murni segar, kantil putih wangi, mawar merah-putih, kenanga hutan, dan ronce rompi melati penutup kemben.',
                        'status_label' => 'PETIK SEGAR H-1 PAGI',
                    ],
                    [
                        'title' => 'Kendi Pratolo Adat Berukir',
                        'description' => 'Kendi tanah liat gerabah tradisional bersulur janur khusus ritual pemecahan pamor pengantin oleh ayahanda tercinta.',
                        'status_label' => 'TERMASUK 2 UNIT',
                    ],
                    [
                        'title' => 'Peralatan Dodol Dawet & Kreweng',
                        'description' => 'Gerobak dawet pikul tradisional, payung kuning peneduh adat, centhong kayu, kreweng tanah liat untuk transaksi simbolis para tamu.',
                        'status_label' => 'SIAP SAJI 100 PORSI',
                    ],
                    [
                        'title' => 'Bleketepe Janur Kuning Asli',
                        'description' => 'Anyaman janur kelapa hijau segar (bleketepe), pisang raja setundun, kelapa gading cengkir, dan tebu wulung penyekat berkah.',
                        'status_label' => 'PEMASANGAN H-1',
                    ],
                ],
                'content' => 'Simbol sakral pensucian lahir batin menjelang ijab qabul, berbalut kehangatan doa restu sesepuh, gemercik air suci pitu sumber, dan semerbak ronce melati sritaman yang menyejukkan sanubari calon pengantin.',
                'img' => 'inspirations/demo_jawa.png',
            ],
            [
                'slug' => 'garden-serenity-pastel',
                'title' => 'Taman Terbuka Pastel untuk Resepsi Intimate',
                'theme' => 'Intimate Garden & Rustic',
                'category_label' => 'RESEPSI OUTDOOR TAMAN',
                'origin_label' => 'Bandung & Sekitarnya',
                'palette_name' => 'Sage Green & Botanical',
                'color_palette' => ['#7F9481', '#B5C4B2', '#EFEAE2'],
                'curator_name' => 'Sekar Jagad Wedding Organizer',
                'estimated_budget' => 'Rp 28jt - 42jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 4 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Golden Hour'],
                    ['label' => 'AREA PROSESI', 'value' => 'Taman / Courtyard'],
                    ['label' => 'KAPASITAS IDEAL', 'value' => '100 - 250 Tamu'],
                ],
                'ritual_steps' => [
                    [
                        'phase_label' => 'TAHAP AWAL • 30 MENIT',
                        'title' => 'Penyambutan Tamu & Welcome Drink',
                        'description' => 'Tamu disambut di area taman dengan sajian minuman segar dan pengisian buku tamu digital.',
                        'meaning' => 'Menciptakan suasana akrab sejak langkah pertama.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'INTI ACARA • 60 MENIT',
                        'title' => 'Pemberkatan / Akad & Prosesi Garden Walk',
                        'description' => 'Pengantin berjalan menyusuri lorong bunga pergola diiringi musik akustik di bawah cahaya senja.',
                        'meaning' => 'Kesederhanaan alam yang membingkai janji suci penuh ketulusan.',
                        'is_highlighted' => true,
                    ],
                    [
                        'phase_label' => 'JAMUAN • 90 MENIT',
                        'title' => 'Long-Table Dinner & Toast Malam',
                        'description' => 'Jamuan makan malam di meja panjang kayu di bawah string lights yang hangat bersama keluarga dan sahabat.',
                        'meaning' => 'Kebersamaan intim tanpa sekat formal yang kaku.',
                        'is_highlighted' => false,
                    ],
                ],
                'equipment_items' => [
                    [
                        'title' => 'Pergola Kayu & Floral Arch',
                        'description' => 'Struktur pergola natural dengan rangkaian dedaunan sage, eucalyptus, dan bunga pastel segar.',
                        'status_label' => 'TERSEDIA PAKET',
                    ],
                    [
                        'title' => 'Long Table & Crossback Chair',
                        'description' => 'Meja jamuan kayu panjang beserta kursi crossback dan runner kain linen.',
                        'status_label' => 'SIAP 200 KURSI',
                    ],
                    [
                        'title' => 'String Lights & Audio Taman',
                        'description' => 'Lampu gantung warm-white tahan cuaca dan tata suara akustik outdoor.',
                        'status_label' => 'TERMASUK INSTALASI',
                    ],
                ],
                'content' => 'Konsep meja panjang ala jamuan taman dengan palet warna sage green, krem, dan rangkaian bunga segar di bawah lampu gantung hangat.',
                'img' => 'inspirations/demo_garden.png',
            ],
            [
                'slug' => 'sculptural-arch-champagne',
                'title' => 'Sculptural Arch & Nuansa Champagne Nude',
                'theme' => 'Modern Minimalist & Clean',
                'category_label' => 'PELAMINAN MODERN MINIMALIS',
                'origin_label' => 'Yogyakarta & Jakarta',
                'palette_name' => 'Champagne & Ivory White',
                'color_palette' => ['#F5ECE0', '#DFC9AE', '#B89F84'],
                'curator_name' => 'Sekar Jagad Wedding Organizer',
                'estimated_budget' => 'Rp 25jt - 38jt',
                'info_highlights' => [
                    ['label' => 'DURASI SETUP', 'value' => 'H-1 Malam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Pagi / Siang Indoor'],
                    ['label' => 'AREA PROSESI', 'value' => 'Ballroom / Glasshouse'],
                    ['label' => 'KAPASITAS IDEAL', 'value' => '200 - 350 Tamu'],
                ],
                'ritual_steps' => [
                    [
                        'phase_label' => 'TAHAP AWAL • 20 MENIT',
                        'title' => 'Grand Entrance Minimalis',
                        'description' => 'Pengantin memasuki ruang resepsi melalui lorong clean-aisle berlatar cahaya alami jendela besar.',
                        'meaning' => 'Menonjolkan keanggunan yang tenang dan modern.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'INTI ACARA • 60 MENIT',
                        'title' => 'Akad & Sesi Tukar Cincin di Pelaminan Arch',
                        'description' => 'Prosesi inti berlangsung di depan backdrop lengkung sculptural berlapis tekstur matte champagne.',
                        'meaning' => 'Simbol keseimbangan, ketulusan, dan kesederhanaan yang abadi.',
                        'is_highlighted' => true,
                    ],
                    [
                        'phase_label' => 'RESEPSI • 90 MENIT',
                        'title' => 'Mingle Reception & Foto Editorial',
                        'description' => 'Sesi ramah tamah dan pemotretan editorial di sudut instalasi bunga kering dan mawar putih.',
                        'meaning' => 'Menghasilkan dokumentasi bersih yang timeless.',
                        'is_highlighted' => false,
                    ],
                ],
                'equipment_items' => [
                    [
                        'title' => 'Panel Sculptural Arch 3 Lapis',
                        'description' => 'Backdrop melengkung finishing matte tekstur batu kapur bernuansa champagne nude.',
                        'status_label' => 'CUSTOM BUILT H-1',
                    ],
                    [
                        'title' => 'Instalasi Bunga Asimetris',
                        'description' => 'Rangkaian mawar ivory, anggrek putih, dan daun pampas kering di sisi kanan-kiri pelaminan.',
                        'status_label' => 'BUNGA SEGAR',
                    ],
                    [
                        'title' => 'Kursi Pelaminan Linen & Karpet Ivory',
                        'description' => 'Sepasang kursi sofa minimalis berlapis linen krem beserta lantai karpet bersih.',
                        'status_label' => 'TERSEDIA PAKET',
                    ],
                ],
                'content' => 'Latar pelaminan melengkung bernuansa champagne nude dan ivory white dengan pencahayaan alami yang lembut serta tatanan bunga minimalis elegan.',
                'img' => 'inspirations/demo_minimalist.png',
            ],
            [
                'slug' => 'editorial-tablescape-amber',
                'title' => 'Editorial Tablescape Linen & Amber Light',
                'theme' => 'Heritage Pendopo & Keraton',
                'category_label' => 'VIP DINING SETUP',
                'origin_label' => 'Solo & Yogyakarta',
                'palette_name' => 'Sunset Ochre & Deep Gold',
                'color_palette' => ['#D39A46', '#9D7333', '#F3DFC1'],
                'curator_name' => 'Sekar Jagad Wedding Organizer',
                'estimated_budget' => 'Rp 1.5jt - 2.5jt / meja',
                'info_highlights' => [
                    ['label' => 'SKALA MEJA', 'value' => '8 - 10 Tamu / Meja'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Malam Hari'],
                    ['label' => 'AREA PROSESI', 'value' => 'Pendopo / VIP Hall'],
                    ['label' => 'GAYA PENATAAN', 'value' => 'Plated Course Dining'],
                ],
                'ritual_steps' => [
                    [
                        'phase_label' => 'TAHAP AWAL • 15 MENIT',
                        'title' => 'Penyambutan Keluarga VIP di Meja Jamuan',
                        'description' => 'Tamu kehormatan diarahkan menuju meja bernomor dengan kartu nama kaligrafi personal.',
                        'meaning' => 'Bentuk penghormatan tertinggi bagi sesepuh dan kerabat dekat.',
                        'is_highlighted' => false,
                    ],
                    [
                        'phase_label' => 'INTI JAMUAN • 60 MENIT',
                        'title' => 'Perjamuan Malam Berlapis Cahaya Lilin',
                        'description' => 'Hidangan disajikan bertahap di atas piring keramik hangat diiringi alunan gamelan lembut atau string quartet.',
                        'meaning' => 'Menghadirkan kehangatan percakapan dan keintiman keluarga.',
                        'is_highlighted' => true,
                    ],
                    [
                        'phase_label' => 'PENUTUP • 20 MENIT',
                        'title' => 'Ucapan Terima Kasih & Souvenir Meja',
                        'description' => 'Pengantin berkeliling menyapa tiap meja VIP sekaligus menyerahkan bingkisan kenangan.',
                        'meaning' => 'Menutup malam dengan rasa syukur yang mendalam.',
                        'is_highlighted' => false,
                    ],
                ],
                'equipment_items' => [
                    [
                        'title' => 'Taplak & Napkin Linen Natural',
                        'description' => 'Kain linen tekstur lembut warna oatmeal dan terracotta dengan ikatan pita satin.',
                        'status_label' => 'LAUNDRY HIGIENIS',
                    ],
                    [
                        'title' => 'Taper Candles & Brass Holders',
                        'description' => 'Lilin panjang anti-tetes dan tempat lilin kuningan antik penambah kehangatan.',
                        'status_label' => 'TERSEDIA PAKET',
                    ],
                    [
                        'title' => 'Menu Cetak & Name Card Kaligrafi',
                        'description' => 'Kertas katun tepi sobek (deckle-edge) bertinta emas untuk setiap kursi tamu VIP.',
                        'status_label' => 'CUSTOM NAMA TAMU',
                    ],
                ],
                'content' => 'Penataan meja jamuan tamu VIP berbalut kain linen natural, menu cetak kaligrafi, serta kilau lilin amber untuk perjamuan malam yang intim.',
                'img' => 'inspirations/demo_tablescape.png',
            ],
        ];
        foreach ($demoInspirations as $inspData) {
            $inspImg = $this->createDemoPublicImage($inspData['img'], $inspData['title']);
            $insp = Inspiration::updateOrCreate(
                ['slug' => $inspData['slug']],
                [
                    'created_by' => $admin->id,
                    'title' => $inspData['title'],
                    'theme' => $inspData['theme'],
                    'category_label' => $inspData['category_label'],
                    'origin_label' => $inspData['origin_label'] ?? null,
                    'palette_name' => $inspData['palette_name'],
                    'color_palette' => $inspData['color_palette'],
                    'curator_name' => $inspData['curator_name'],
                    'estimated_budget' => $inspData['estimated_budget'],
                    'info_highlights' => $inspData['info_highlights'] ?? null,
                    'ritual_steps' => $inspData['ritual_steps'] ?? null,
                    'equipment_items' => $inspData['equipment_items'] ?? null,
                    'content' => $inspData['content'],
                    'status' => 'published',
                ]
            );
            if ($insp->images()->count() === 0) {
                $insp->images()->create([
                    'image_path' => $inspImg,
                    'is_cover' => true,
                    'sort_order' => 0,
                ]);
            }
        }

        // 11. Vendor Jember & Jatim + 12 Inspirasi Tambahan + Bersihkan duplikat gambar demo > 1
        $this->seedJemberVendors();
        $this->seedAdditionalInspirations($admin);
        $this->trimExtraDemoImages();
    }

    /**
     * Sisakan maksimal 1 gambar demo untuk tiap paket, album portofolio, inspirasi, dan vendor.
     */
    private function trimExtraDemoImages(): void
    {
        $uploader = app(ImageUploadService::class);

        if (Storage::disk('public')->exists('vendors/demo_banner.png')) {
            VendorProfile::where('cover_url', 'vendors/demo_banner.png')->update(['cover_url' => null]);
            $uploader->deletePair('vendors/demo_banner.png');
        }

        Package::with('images', 'galleries')->chunkById(50, function ($packages) use ($uploader) {
            foreach ($packages as $package) {
                if ($package->images->count() > 1) {
                    $keep = $package->images->firstWhere('is_cover', true) ?? $package->images->first();
                    foreach ($package->images as $img) {
                        if ($img->id === $keep->id) {
                            continue;
                        }
                        if (str_contains((string) $img->image_path, 'demo_')) {
                            $uploader->deletePair($img->image_path, $img->thumbnail_url);
                            $package->galleries()->where('file_path', $img->image_path)->delete();
                            $img->delete();
                        }
                    }
                    $keep->update(['is_cover' => true, 'sort_order' => 0]);
                }
            }
        });

        VendorPortfolio::with('images')->chunkById(50, function ($albums) use ($uploader) {
            foreach ($albums as $album) {
                if ($album->images->count() > 1) {
                    $keep = $album->images->firstWhere('is_cover', true) ?? $album->images->first();
                    foreach ($album->images as $img) {
                        if ($img->id === $keep->id) {
                            continue;
                        }
                        if (str_contains((string) $img->image_url, 'demo_')) {
                            $uploader->deletePair($img->image_url, $img->thumbnail_url);
                            $img->delete();
                        }
                    }
                    $keep->update(['is_cover' => true, 'order_index' => 0]);
                }
            }
        });

        Inspiration::with('images')->chunkById(50, function ($inspirations) use ($uploader) {
            foreach ($inspirations as $insp) {
                if ($insp->images->count() > 1) {
                    $keep = $insp->images->firstWhere('is_cover', true) ?? $insp->images->first();
                    foreach ($insp->images as $img) {
                        if ($img->id === $keep->id) {
                            continue;
                        }
                        if (str_contains((string) $img->image_path, 'demo_')) {
                            $uploader->deletePair($img->image_path);
                            $img->delete();
                        }
                    }
                    $keep->update(['is_cover' => true, 'sort_order' => 0]);
                }
            }
        });
    }

    /**
     * 6 vendor terverifikasi + ~28 paket (mayoritas Jember & Jatim).
     */
    private function seedJemberVendors(): void
    {
        $uploader = app(ImageUploadService::class);
        $admin = User::where('email', 'admin@sakura.test')->first();
        $docNib = VerificationDocument::where('slug', 'nib')->first();
        $docKtp = VerificationDocument::where('slug', 'ktp_pemilik')->first();

        $catIntimate = PackageCategory::where('slug', 'intimate-akad')->first();
        $catBallroom = PackageCategory::where('slug', 'royal-ballroom')->first();
        $catGarden = PackageCategory::where('slug', 'outdoor-garden')->first();

        $vendors = [
            [
                'email' => 'vendor.jember1@sakura.test',
                'name' => 'Dewi Anggraini',
                'brand_name' => 'Jember Heritage Wedding',
                'address' => 'Jl. Kalimantan No. 12, Sumbersari, Jember',
                'description' => 'Wedding organizer spesialis adat Jawa & intimate di Jember dengan tim berpengalaman 10 tahun.',
                'whatsapp' => '082100000011',
                'rating' => 4.7,
                'review_count' => 28,
                'bank' => ['BCA', '7766554433', 'PT Jember Heritage Abadi'],
                'nib' => '9120301122334',
                'npwp' => '09.234.567.8-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Akad Intimate Jember', 'price' => 18000000, 'cap' => 80, 'min' => 50, 'max' => 100, 'hours' => 6, 'loc' => 'Jember Kota', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'intimate', 'name' => 'Paket Siraman & Akad Sumbersari', 'price' => 22000000, 'cap' => 100, 'min' => 60, 'max' => 120, 'hours' => 7, 'loc' => 'Sumbersari, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => false],
                    ['cat' => 'garden', 'name' => 'Paket Garden Party Patrang', 'price' => 35000000, 'cap' => 200, 'min' => 120, 'max' => 250, 'hours' => 8, 'loc' => 'Patrang, Jember', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Jember Classic', 'price' => 75000000, 'cap' => 400, 'min' => 250, 'max' => 500, 'hours' => 10, 'loc' => 'Kaliwates, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Royal Ballroom Jember', 'price' => 95000000, 'cap' => 600, 'min' => 400, 'max' => 700, 'hours' => 10, 'loc' => 'Kaliwates, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                ],
            ],
            [
                'email' => 'vendor.jember2@sakura.test',
                'name' => 'Fajar Ramadhan',
                'brand_name' => 'Ratu Gading Organizer',
                'address' => 'Jl. Gajah Mada No. 45, Kaliwates, Jember',
                'description' => 'Vendor premium Jember untuk resepsi ballroom dan garden mewah dengan dekorasi bunga segar.',
                'whatsapp' => '082100000012',
                'rating' => 4.9,
                'review_count' => 42,
                'bank' => ['Mandiri', '1310099887766', 'PT Ratu Gading Event'],
                'nib' => '9120302233445',
                'npwp' => '09.345.678.9-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Lamaran Intimate Ratu Gading', 'price' => 15000000, 'cap' => 60, 'min' => 40, 'max' => 80, 'hours' => 5, 'loc' => 'Kaliwates, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Serenity Ajung', 'price' => 45000000, 'cap' => 250, 'min' => 150, 'max' => 300, 'hours' => 8, 'loc' => 'Ajung, Jember', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Sunset Garden Rambipuji', 'price' => 38000000, 'cap' => 180, 'min' => 100, 'max' => 220, 'hours' => 7, 'loc' => 'Rambipuji, Jember', 'venue' => 'outdoor', 'catering' => false, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Grand Ballroom Jember', 'price' => 120000000, 'cap' => 800, 'min' => 500, 'max' => 900, 'hours' => 11, 'loc' => 'Kaliwates, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Luxury Ballroom Ambulu', 'price' => 140000000, 'cap' => 1000, 'min' => 700, 'max' => 1200, 'hours' => 12, 'loc' => 'Ambulu, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                ],
            ],
            [
                'email' => 'vendor.jember3@sakura.test',
                'name' => 'Siti Nurhaliza',
                'brand_name' => 'Pendopo Ajung Wedding',
                'address' => 'Jl. Manggar No. 8, Ajung, Jember',
                'description' => 'Spesialis pernikahan adat Jawa dengan pendopo dan dekorasi gebyok ukir di Jember.',
                'whatsapp' => '082100000013',
                'rating' => 4.5,
                'review_count' => 18,
                'bank' => ['BRI', '334455667788', 'PT Pendopo Ajung'],
                'nib' => '9120303344556',
                'npwp' => '09.456.789.0-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Akad Pendopo Klasik', 'price' => 20000000, 'cap' => 90, 'min' => 60, 'max' => 110, 'hours' => 6, 'loc' => 'Ajung, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'intimate', 'name' => 'Paket Siraman Adat Jawa Jember', 'price' => 17000000, 'cap' => 70, 'min' => 40, 'max' => 90, 'hours' => 5, 'loc' => 'Patrang, Jember', 'venue' => 'indoor', 'catering' => false, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Tradisional Tanggul', 'price' => 32000000, 'cap' => 200, 'min' => 120, 'max' => 250, 'hours' => 7, 'loc' => 'Tanggul, Jember', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => false],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Pendopo Jember', 'price' => 70000000, 'cap' => 350, 'min' => 200, 'max' => 450, 'hours' => 9, 'loc' => 'Jember Kota', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                ],
            ],
            [
                'email' => 'vendor.jember4@sakura.test',
                'name' => 'Bayu Setiawan',
                'brand_name' => 'Sakura Timur WO',
                'address' => 'Jl. Hayam Wuruk No. 77, Banyuwangi',
                'description' => 'Vendor regional Jawa Timur bagian timur, melayani Banyuwangi, Jember, Bondowoso.',
                'whatsapp' => '082100000014',
                'rating' => 4.3,
                'review_count' => 12,
                'bank' => ['BNI', '556677889900', 'PT Sakura Timur'],
                'nib' => '9120304455667',
                'npwp' => '09.567.890.1-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Akad Banyuwangi', 'price' => 19000000, 'cap' => 80, 'min' => 50, 'max' => 100, 'hours' => 6, 'loc' => 'Banyuwangi', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Ijen View', 'price' => 40000000, 'cap' => 220, 'min' => 130, 'max' => 280, 'hours' => 8, 'loc' => 'Banyuwangi', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Bondowoso', 'price' => 36000000, 'cap' => 200, 'min' => 120, 'max' => 250, 'hours' => 7, 'loc' => 'Bondowoso', 'venue' => 'outdoor', 'catering' => false, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Banyuwangi', 'price' => 85000000, 'cap' => 450, 'min' => 300, 'max' => 550, 'hours' => 10, 'loc' => 'Banyuwangi', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Jember Timur', 'price' => 78000000, 'cap' => 400, 'min' => 250, 'max' => 500, 'hours' => 9, 'loc' => 'Ambulu, Jember', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => false],
                ],
            ],
            [
                'email' => 'vendor.jember5@sakura.test',
                'name' => 'Rina Kartika',
                'brand_name' => 'Lumajang Garden Party',
                'address' => 'Jl. Ahmad Yani No. 33, Lumajang',
                'description' => 'Vendor spesialis garden party & intimate outdoor di Lumajang dan sekitarnya.',
                'whatsapp' => '082100000015',
                'rating' => 4.4,
                'review_count' => 15,
                'bank' => ['BCA', '8877665544', 'PT Lumajang Garden'],
                'nib' => '9120305566778',
                'npwp' => '09.678.901.2-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Intimate Lumajang', 'price' => 16000000, 'cap' => 70, 'min' => 40, 'max' => 90, 'hours' => 5, 'loc' => 'Lumajang', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => false],
                    ['cat' => 'garden', 'name' => 'Paket Garden Semeru View', 'price' => 30000000, 'cap' => 180, 'min' => 100, 'max' => 220, 'hours' => 7, 'loc' => 'Lumajang', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Intimate Jember Selatan', 'price' => 28000000, 'cap' => 150, 'min' => 80, 'max' => 180, 'hours' => 6, 'loc' => 'Jember Selatan', 'venue' => 'outdoor', 'catering' => false, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Lumajang', 'price' => 65000000, 'cap' => 300, 'min' => 180, 'max' => 400, 'hours' => 9, 'loc' => 'Lumajang', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                ],
            ],
            [
                'email' => 'vendor.jember6@sakura.test',
                'name' => 'Agus Prasetyo',
                'brand_name' => 'Probolinggo Royal Wedding',
                'address' => 'Jl. Suroyo No. 19, Probolinggo',
                'description' => 'Vendor premium Probolinggo untuk resepsi ballroom dan akad intimate.',
                'whatsapp' => '082100000016',
                'rating' => 4.6,
                'review_count' => 22,
                'bank' => ['Mandiri', '1310011223344', 'PT Probolinggo Royal'],
                'nib' => '9120306677889',
                'npwp' => '09.789.012.3-621.000',
                'packages' => [
                    ['cat' => 'intimate', 'name' => 'Paket Akad Probolinggo', 'price' => 21000000, 'cap' => 90, 'min' => 60, 'max' => 110, 'hours' => 6, 'loc' => 'Probolinggo', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'garden', 'name' => 'Paket Garden Bromo View', 'price' => 48000000, 'cap' => 260, 'min' => 160, 'max' => 320, 'hours' => 8, 'loc' => 'Probolinggo', 'venue' => 'outdoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Royal Ballroom Probolinggo', 'price' => 110000000, 'cap' => 700, 'min' => 450, 'max' => 800, 'hours' => 11, 'loc' => 'Probolinggo', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'ballroom', 'name' => 'Paket Ballroom Jember Probolinggo', 'price' => 88000000, 'cap' => 500, 'min' => 320, 'max' => 600, 'hours' => 10, 'loc' => 'Jember Kota', 'venue' => 'indoor', 'catering' => true, 'deco' => true, 'doc' => true],
                    ['cat' => 'intimate', 'name' => 'Paket Lamaran Intimate Probolinggo', 'price' => 14000000, 'cap' => 50, 'min' => 30, 'max' => 70, 'hours' => 4, 'loc' => 'Probolinggo', 'venue' => 'indoor', 'catering' => false, 'deco' => true, 'doc' => true],
                ],
            ],
        ];

        $catMap = [
            'intimate' => $catIntimate,
            'ballroom' => $catBallroom,
            'garden' => $catGarden,
        ];

        foreach ($vendors as $vendorData) {
            $vendorSlug = Str::slug($vendorData['brand_name']);
            $vendorLogoPath = $this->createDemoPublicImage("vendors/demo_{$vendorSlug}_logo.png", $vendorData['brand_name']);

            $vendorUser = User::updateOrCreate(
                ['email' => $vendorData['email']],
                [
                    'name' => $vendorData['name'],
                    'position' => 'Owner',
                    'whatsapp' => $vendorData['whatsapp'],
                    'password' => 'password123',
                    'role' => 'vendor',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            $profile = VendorProfile::updateOrCreate(
                ['user_id' => $vendorUser->id],
                [
                    'brand_name' => $vendorData['brand_name'],
                    'address' => $vendorData['address'],
                    'description' => $vendorData['description'],
                    'logo_path' => $vendorLogoPath,
                    'cover_url' => null,
                    'business_whatsapp' => $vendorData['whatsapp'],
                    'nib' => $vendorData['nib'],
                    'npwp' => $vendorData['npwp'],
                    'social_media' => '@' . $vendorSlug,
                    'bank_name' => $vendorData['bank'][0],
                    'bank_account_number' => $vendorData['bank'][1],
                    'bank_account_holder' => $vendorData['bank'][2],
                    'rating' => $vendorData['rating'],
                    'review_count' => $vendorData['review_count'],
                    'verification_status' => VendorVerificationStatus::APPROVED,
                    'rejection_reason' => null,
                ]
            );

            if ($profile->verifications()->count() === 0 && $admin && $docNib && $docKtp) {
                $verification = VendorVerification::create([
                    'vendor_profile_id' => $profile->id,
                    'status' => VendorVerificationStatus::APPROVED,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now()->subDays(rand(2, 20)),
                    'submitted_at' => now()->subDays(rand(21, 40)),
                ]);

                foreach ([$docNib, $docKtp] as $doc) {
                    $path = $this->createDemoPrivateDocument($profile->id, $doc->slug);
                    VendorVerificationDetail::create([
                        'vendor_verification_id' => $verification->id,
                        'verification_document_id' => $doc->id,
                        'file_path' => $path,
                        'original_name' => "{$doc->slug}_{$vendorSlug}.pdf",
                        'mime_type' => 'application/pdf',
                        'file_size' => 1024,
                    ]);
                }
            }

            foreach ($vendorData['packages'] as $pkgData) {
                $category = $catMap[$pkgData['cat']] ?? $catIntimate;
                $slug = Str::slug($pkgData['name']);

                $package = Package::updateOrCreate(
                    ['vendor_id' => $profile->id, 'name' => $pkgData['name']],
                    [
                        'package_category_id' => $category->id,
                        'description' => 'Paket ' . $pkgData['name'] . ' oleh ' . $vendorData['brand_name'] . ' di ' . $pkgData['loc'] . '.',
                        'base_price' => $pkgData['price'],
                        'guest_capacity' => $pkgData['cap'],
                        'capacity_min' => $pkgData['min'],
                        'capacity_max' => $pkgData['max'],
                        'duration_hours' => $pkgData['hours'],
                        'location' => $pkgData['loc'],
                        'venue_type' => $pkgData['venue'],
                        'status' => 'active',
                        'has_catering' => $pkgData['catering'],
                        'has_decoration' => $pkgData['deco'],
                        'has_documentation' => $pkgData['doc'],
                    ]
                );

                if ($package->images()->count() === 0) {
                    $imgPath = $this->createDemoPublicImage("packages/demo_{$slug}_cover.png", $pkgData['name']);
                    $thumbPath = $uploader->ensureThumbnailForStoredImage(
                        $imgPath,
                        "packages/thumbs/demo_{$slug}_cover.png"
                    );
                    $package->images()->create([
                        'image_path' => $imgPath,
                        'thumbnail_url' => $thumbPath,
                        'caption' => 'Tampak Utama ' . $pkgData['name'],
                        'is_cover' => true,
                        'sort_order' => 0,
                    ]);
                }

                if ($package->facilities()->count() === 0) {
                    $package->facilities()->create(['name' => 'Tim Wedding Organizer', 'detail' => '6 Kru Profesional', 'sort_order' => 1]);
                    $package->facilities()->create(['name' => 'Dekorasi & Tata Cahaya', 'detail' => 'Bunga Segar Pilihan', 'sort_order' => 2]);
                    if ($pkgData['catering']) {
                        $package->facilities()->create(['name' => 'Katering Prasmanan', 'detail' => 'Menu Nusantara & Internasional', 'sort_order' => 3]);
                    }
                    if ($pkgData['doc']) {
                        $package->facilities()->create(['name' => 'Dokumentasi Foto & Video', 'detail' => 'Album + Sinematik', 'sort_order' => 4]);
                    }
                }

                $this->seedCostBreakdowns($package);

                if ($package->timelines()->count() === 0) {
                    $package->timelines()->create(['phase_title' => 'H-30', 'activity' => 'Technical meeting & finalisasi rundown dengan vendor.', 'sort_order' => 1]);
                    $package->timelines()->create(['phase_title' => 'Hari-H', 'activity' => 'Koordinasi penuh acara dan dokumentasi.', 'sort_order' => 2]);
                }
            }
        }
    }

    /**
     * 12 inspirasi tambahan (variasi tema, palet, ritual).
     */
    private function seedAdditionalInspirations(User $admin): void
    {
        $inspirations = [
            [
                'slug' => 'rustic-barn-jember',
                'title' => 'Rustic Barn & Golden Hour Jember',
                'theme' => 'Rustic & Countryside',
                'category_label' => 'RESEPSI RUSTIC TERBUKA',
                'origin_label' => 'Jember & Sekitarnya',
                'palette_name' => 'Terracotta & Warm Wood',
                'color_palette' => ['#B5651D', '#D9A066', '#F2E3D5'],
                'estimated_budget' => 'Rp 25jt - 40jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Golden Hour'],
                    ['label' => 'AREA PROSESI', 'value' => 'Ladang / Barn'],
                    ['label' => 'KAPASITAS', 'value' => '150 - 300 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan Tamu di Gerbang Ladang', 'description' => 'Tamu disambut dengan welcome drink dan papan nama kayu.', 'meaning' => 'Suasana hangat pedesaan sejak awal.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Bawah Rangkaian Bunga Kering', 'description' => 'Prosesi akad di altar rustic dengan bunga kering dan lampu tumblr.', 'meaning' => 'Kesederhanaan yang membingkai janji suci.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Jamuan Long Table & Live Acoustic', 'description' => 'Makan malam bersama di meja panjang dengan musik akustik.', 'meaning' => 'Keintiman tanpa sekat formal.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Kayu Rustic', 'description' => 'Rangka kayu jati bekas dengan bunga kering dan lampu tumblr.', 'status_label' => 'TERSEDIA PAKET'],
                    ['title' => 'Long Table & Bench Kayu', 'description' => 'Meja panjang dan bangku kayu solid untuk 150 tamu.', 'status_label' => 'SIAP 150 KURSI'],
                    ['title' => 'String Lights & Lantern', 'description' => 'Lampu gantung warm-white dan lentera kayu.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep rustic barn dengan palet terracotta, kayu hangat, dan bunga kering untuk resepsi sore yang intim di Jember.',
            ],
            [
                'slug' => 'beach-banyuwangi',
                'title' => 'Beach Wedding Banyuwangi',
                'theme' => 'Beach & Coastal',
                'category_label' => 'RESEPSI PANTAI',
                'origin_label' => 'Banyuwangi',
                'palette_name' => 'Ocean Blue & Sand',
                'color_palette' => ['#2E86AB', '#A8DADC', '#F1FAEE'],
                'estimated_budget' => 'Rp 35jt - 55jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Sunset'],
                    ['label' => 'AREA PROSESI', 'value' => 'Pantai / Tepi Laut'],
                    ['label' => 'KAPASITAS', 'value' => '100 - 250 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan Tamu di Tepi Pantai', 'description' => 'Tamu disambut dengan kelapa muda dan kursi bambu.', 'meaning' => 'Suasana pantai yang santai dan hangat.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Bambu Menghadap Laut', 'description' => 'Prosesi akad di altar bambu dengan latar ombak dan sunset.', 'meaning' => 'Janji suci di bawah langit terbuka.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Jamuan Seafood & Fire Dance', 'description' => 'Jamuan seafood segar dan pertunjukan api di pantai.', 'meaning' => 'Perayaan penuh energi dan kehangatan.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Bambu & Kain Putih', 'description' => 'Rangka bambu dengan kain putih dan bunga tropis.', 'status_label' => 'TERSEDIA PAKET'],
                    ['title' => 'Kursi Bambu & Payung', 'description' => 'Kursi bambu dan payung pantai untuk 200 tamu.', 'status_label' => 'SIAP 200 KURSI'],
                    ['title' => 'Sound System Outdoor', 'description' => 'Tata suara tahan angin dan pasir.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep beach wedding dengan palet biru laut dan pasir, altar bambu, dan jamuan seafood di tepi pantai Banyuwangi.',
            ],
            [
                'slug' => 'modern-javanese-surabaya',
                'title' => 'Modern Javanese di Surabaya',
                'theme' => 'Modern Javanese',
                'category_label' => 'RESEPSI ADAT MODERN',
                'origin_label' => 'Surabaya',
                'palette_name' => 'Deep Green & Gold',
                'color_palette' => ['#1B4332', '#D4AF37', '#F2E9E4'],
                'estimated_budget' => 'Rp 60jt - 90jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 6 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Siang / Malam'],
                    ['label' => 'AREA PROSESI', 'value' => 'Ballroom / Gedung'],
                    ['label' => 'KAPASITAS', 'value' => '400 - 800 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan Tamu dengan Gamelan', 'description' => 'Tamu disambut alunan gamelan dan penari tradisional.', 'meaning' => 'Menghormati budaya Jawa.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 90 MENIT', 'title' => 'Prosesi Panggih & Akad', 'description' => 'Prosesi panggih dengan dekorasi gebyok modern dan pencahayaan emas.', 'meaning' => 'Simbol penyatuan dua keluarga.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 120 MENIT', 'title' => 'Jamuan Prasmanan & Foto Keluarga', 'description' => 'Jamuan prasmanan mewah dan sesi foto keluarga besar.', 'meaning' => 'Kebersamaan dan silaturahmi.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Gebyok Ukir Modern', 'description' => 'Gebyok ukir jati dengan finishing emas dan lampu kristal.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Meja Prasmanan & Chafing Dish', 'description' => 'Meja prasmanan panjang dengan chafing dish stainless.', 'status_label' => 'SIAP 20 MENU'],
                    ['title' => 'Panggung & Tata Cahaya', 'description' => 'Panggung utama dengan tata cahaya profesional.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep modern Javanese dengan palet hijau tua dan emas, gebyok ukir modern, dan gamelan untuk resepsi megah di Surabaya.',
            ],
            [
                'slug' => 'minimalist-malang',
                'title' => 'Minimalist White Malang',
                'theme' => 'Modern Minimalist',
                'category_label' => 'PELAMINAN MINIMALIS',
                'origin_label' => 'Malang',
                'palette_name' => 'White & Soft Grey',
                'color_palette' => ['#FFFFFF', '#E0E0E0', '#BDBDBD'],
                'estimated_budget' => 'Rp 30jt - 45jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Pagi / Siang'],
                    ['label' => 'AREA PROSESI', 'value' => 'Glasshouse / Indoor'],
                    ['label' => 'KAPASITAS', 'value' => '200 - 350 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 20 MENIT', 'title' => 'Grand Entrance Minimalis', 'description' => 'Pengantin masuk melalui lorong putih bersih.', 'meaning' => 'Keanggunan yang tenang.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Putih Geometris', 'description' => 'Prosesi akad di altar putih dengan bentuk geometris.', 'meaning' => 'Kesederhanaan yang abadi.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Mingle Reception & Foto Editorial', 'description' => 'Sesi ramah tamah dan foto editorial minimalis.', 'meaning' => 'Dokumentasi bersih yang timeless.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Putih Geometris', 'description' => 'Backdrop putih dengan panel geometris dan bunga putih.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Kursi Putih & Meja Marmer', 'description' => 'Kursi putih dan meja marmer untuk 300 tamu.', 'status_label' => 'SIAP 300 KURSI'],
                    ['title' => 'Lighting Studio', 'description' => 'Tata cahaya studio untuk foto editorial.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep minimalis putih dengan palet netral, altar geometris, dan pencahayaan studio untuk resepsi bersih di Malang.',
            ],
            [
                'slug' => 'tropical-bali',
                'title' => 'Tropical Bali Garden',
                'theme' => 'Tropical & Bali',
                'category_label' => 'RESEPSI TROPIS',
                'origin_label' => 'Bali',
                'palette_name' => 'Tropical Green & Coral',
                'color_palette' => ['#2D6A4F', '#FF7F50', '#FEFAE0'],
                'estimated_budget' => 'Rp 50jt - 80jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 6 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Sunset'],
                    ['label' => 'AREA PROSESI', 'value' => 'Taman Tropis / Villa'],
                    ['label' => 'KAPASITAS', 'value' => '150 - 300 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan dengan Bunga Kamboja', 'description' => 'Tamu disambut dengan kalung bunga kamboja.', 'meaning' => 'Keramahan khas Bali.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Tropis', 'description' => 'Prosesi akad di altar dengan daun tropis dan bunga coral.', 'meaning' => 'Kesegaran alam tropis.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 120 MENIT', 'title' => 'Jamuan Tropis & Tari Bali', 'description' => 'Jamuan buah tropis dan pertunjukan tari Bali.', 'meaning' => 'Perayaan penuh warna dan budaya.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Daun Tropis', 'description' => 'Rangkaian daun tropis dan bunga coral segar.', 'status_label' => 'BUNGA SEGAR'],
                    ['title' => 'Kursi Rotan & Payung', 'description' => 'Kursi rotan dan payung tropis untuk 250 tamu.', 'status_label' => 'SIAP 250 KURSI'],
                    ['title' => 'Tenda & Lighting Tropis', 'description' => 'Tenda putih dan lampu gantung tropis.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep tropical Bali dengan palet hijau tropis dan coral, altar daun tropis, dan jamuan buah untuk resepsi penuh warna di Bali.',
            ],
            [
                'slug' => 'industrial-jakarta',
                'title' => 'Industrial Chic Jakarta',
                'theme' => 'Industrial & Urban',
                'category_label' => 'RESEPSI URBAN',
                'origin_label' => 'Jakarta',
                'palette_name' => 'Charcoal & Copper',
                'color_palette' => ['#36454F', '#B87333', '#D3D3D3'],
                'estimated_budget' => 'Rp 70jt - 110jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Malam'],
                    ['label' => 'AREA PROSESI', 'value' => 'Warehouse / Loft'],
                    ['label' => 'KAPASITAS', 'value' => '300 - 600 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan di Warehouse', 'description' => 'Tamu disambut dengan musik DJ dan welcome drink.', 'meaning' => 'Suasana urban yang modern.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Baja & Kaca', 'description' => 'Prosesi akad di altar baja dan kaca dengan lampu Edison.', 'meaning' => 'Kekuatan dan transparansi.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 120 MENIT', 'title' => 'Jamuan Cocktail & Live Band', 'description' => 'Jamuan cocktail dan pertunjukan live band.', 'meaning' => 'Perayaan urban penuh energi.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Baja & Kaca', 'description' => 'Struktur baja dan kaca dengan lampu Edison.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Bar Cocktail & Sofa', 'description' => 'Bar cocktail dan sofa kulit untuk lounge.', 'status_label' => 'TERSEDIA PAKET'],
                    ['title' => 'Sound & Lighting Pro', 'description' => 'Tata suara dan cahaya profesional untuk live band.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep industrial chic dengan palet charcoal dan tembaga, altar baja dan kaca, serta live band untuk resepsi urban di Jakarta.',
            ],
            [
                'slug' => 'vintage-solo',
                'title' => 'Vintage Heritage Solo',
                'theme' => 'Vintage & Heritage',
                'category_label' => 'RESEPSI HERITAGE',
                'origin_label' => 'Solo',
                'palette_name' => 'Dusty Rose & Gold',
                'color_palette' => ['#C9A9A6', '#D4AF37', '#F5E6E8'],
                'estimated_budget' => 'Rp 40jt - 65jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 6 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Siang / Sore'],
                    ['label' => 'AREA PROSESI', 'value' => 'Pendopo / Heritage Building'],
                    ['label' => 'KAPASITAS', 'value' => '250 - 450 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan di Pendopo', 'description' => 'Tamu disambut dengan teh dan kue tradisional.', 'meaning' => 'Keramahan heritage Jawa.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 90 MENIT', 'title' => 'Akad di Pendopo Kuno', 'description' => 'Prosesi akad di pendopo kuno dengan dekorasi vintage.', 'meaning' => 'Menghormati warisan budaya.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 120 MENIT', 'title' => 'Jamuan Heritage & Foto Keluarga', 'description' => 'Jamuan tradisional dan sesi foto keluarga besar.', 'meaning' => 'Silaturahmi lintas generasi.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Dekorasi Pendopo Vintage', 'description' => 'Dekorasi vintage dengan bunga dusty rose dan emas.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Meja & Kursi Antik', 'description' => 'Meja dan kursi antik untuk 400 tamu.', 'status_label' => 'SIAP 400 KURSI'],
                    ['title' => 'Lampu Gantung Klasik', 'description' => 'Lampu gantung klasik dan lilin untuk suasana hangat.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep vintage heritage dengan palet dusty rose dan emas, dekorasi pendopo kuno, dan jamuan tradisional di Solo.',
            ],
            [
                'slug' => 'bohemian-yogya',
                'title' => 'Bohemian Rhapsody Yogyakarta',
                'theme' => 'Bohemian & Free Spirit',
                'category_label' => 'RESEPSI BOHEMIAN',
                'origin_label' => 'Yogyakarta',
                'palette_name' => 'Mustard & Teal',
                'color_palette' => ['#D4A017', '#008080', '#F5F5DC'],
                'estimated_budget' => 'Rp 35jt - 55jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Sunset'],
                    ['label' => 'AREA PROSESI', 'value' => 'Taman / Ladang'],
                    ['label' => 'KAPASITAS', 'value' => '100 - 250 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan dengan Karpet Tenun', 'description' => 'Tamu disambut di atas karpet tenun dan bantal lantai.', 'meaning' => 'Suasana bebas dan santai.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Macrame', 'description' => 'Prosesi akad di altar macrame dengan bunga liar.', 'meaning' => 'Kebebasan dan keindahan alam.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Jamuan Tapas & Live Acoustic', 'description' => 'Jamuan tapas dan musik akustik di taman.', 'meaning' => 'Keintiman penuh kebebasan.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Macrame & Bunga Liar', 'description' => 'Macrame besar dengan bunga liar dan pampas.', 'status_label' => 'TERSEDIA PAKET'],
                    ['title' => 'Bantal Lantai & Karpet Tenun', 'description' => 'Bantal lantai dan karpet tenun untuk 150 tamu.', 'status_label' => 'SIAP 150 SET'],
                    ['title' => 'Lampu Tumblr & String Lights', 'description' => 'Lampu tumblr dan string lights untuk suasana hangat.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep bohemian dengan palet mustard dan teal, altar macrame, dan jamuan tapas untuk resepsi bebas di Yogyakarta.',
            ],
            [
                'slug' => 'royal-purple-jember',
                'title' => 'Royal Purple Grand Jember',
                'theme' => 'Royal & Grand',
                'category_label' => 'RESEPSI ROYAL',
                'origin_label' => 'Jember',
                'palette_name' => 'Royal Purple & Gold',
                'color_palette' => ['#4B0082', '#D4AF37', '#F8F8FF'],
                'estimated_budget' => 'Rp 80jt - 130jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 7 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Malam'],
                    ['label' => 'AREA PROSESI', 'value' => 'Grand Ballroom'],
                    ['label' => 'KAPASITAS', 'value' => '500 - 1000 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Grand Entrance Royal', 'description' => 'Pengantin masuk melalui lorong ungu dengan lampu kristal.', 'meaning' => 'Kemegahan dan kehormatan.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 90 MENIT', 'title' => 'Akad di Altar Royal', 'description' => 'Prosesi akad di altar ungu dengan dekorasi emas.', 'meaning' => 'Simbol kebesaran dan kemuliaan.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 180 MENIT', 'title' => 'Jamuan Royal & Foto Keluarga', 'description' => 'Jamuan mewah dan sesi foto keluarga besar.', 'meaning' => 'Perayaan penuh kemegahan.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Royal Purple', 'description' => 'Backdrop ungu dengan ornamen emas dan lampu kristal.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Meja & Kursi Royal', 'description' => 'Meja dan kursi berlapis kain ungu untuk 800 tamu.', 'status_label' => 'SIAP 800 KURSI'],
                    ['title' => 'Chandelier & Lighting', 'description' => 'Chandelier kristal dan tata cahaya profesional.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep royal grand dengan palet ungu dan emas, altar mewah, dan jamuan royal untuk resepsi megah di Jember.',
            ],
            [
                'slug' => 'eco-green-surabaya',
                'title' => 'Eco Green Sustainable Surabaya',
                'theme' => 'Eco & Sustainable',
                'category_label' => 'RESEPSI RAMAH LINGKUNGAN',
                'origin_label' => 'Surabaya',
                'palette_name' => 'Forest Green & Natural',
                'color_palette' => ['#228B22', '#8FBC8F', '#F5F5DC'],
                'estimated_budget' => 'Rp 30jt - 50jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 5 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Pagi / Siang'],
                    ['label' => 'AREA PROSESI', 'value' => 'Taman / Greenhouse'],
                    ['label' => 'KAPASITAS', 'value' => '150 - 300 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan dengan Tanaman Herbal', 'description' => 'Tamu disambut dengan welcome drink herbal dan tanaman kecil.', 'meaning' => 'Kesegaran dan keberlanjutan.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Hijau', 'description' => 'Prosesi akad di altar hijau dengan tanaman hidup.', 'meaning' => 'Harmoni dengan alam.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Jamuan Organik & Workshop', 'description' => 'Jamuan organik dan workshop menanam mini herb.', 'meaning' => 'Kepedulian lingkungan.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Tanaman Hidup', 'description' => 'Altar dengan tanaman hidup dan bunga segar.', 'status_label' => 'TERSEDIA PAKET'],
                    ['title' => 'Meja & Kursi Daur Ulang', 'description' => 'Meja dan kursi dari kayu daur ulang untuk 250 tamu.', 'status_label' => 'SIAP 250 KURSI'],
                    ['title' => 'Lighting Hemat Energi', 'description' => 'Lampu LED hemat energi untuk suasana hangat.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep eco green dengan palet hijau hutan, altar tanaman hidup, dan jamuan organik untuk resepsi ramah lingkungan di Surabaya.',
            ],
            [
                'slug' => 'art-deco-jakarta',
                'title' => 'Art Deco Glamour Jakarta',
                'theme' => 'Art Deco & Glamour',
                'category_label' => 'RESEPSI GLAMOUR',
                'origin_label' => 'Jakarta',
                'palette_name' => 'Black & Gold',
                'color_palette' => ['#000000', '#D4AF37', '#F5F5F5'],
                'estimated_budget' => 'Rp 90jt - 150jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 6 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Malam'],
                    ['label' => 'AREA PROSESI', 'value' => 'Ballroom / Hotel'],
                    ['label' => 'KAPASITAS', 'value' => '400 - 800 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Red Carpet Entrance', 'description' => 'Pengantin masuk melalui red carpet dengan lampu sorot.', 'meaning' => 'Kemewahan dan keanggunan.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 90 MENIT', 'title' => 'Akad di Altar Art Deco', 'description' => 'Prosesi akad di altar art deco dengan ornamen emas.', 'meaning' => 'Keindahan geometris yang abadi.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 150 MENIT', 'title' => 'Jamuan Glamour & Live Orchestra', 'description' => 'Jamuan mewah dan pertunjukan live orchestra.', 'meaning' => 'Perayaan penuh kemewahan.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Art Deco', 'description' => 'Backdrop art deco hitam dengan ornamen emas.', 'status_label' => 'CUSTOM BUILT'],
                    ['title' => 'Meja & Kursi Glamour', 'description' => 'Meja dan kursi berlapis beludru hitam untuk 600 tamu.', 'status_label' => 'SIAP 600 KURSI'],
                    ['title' => 'Chandelier & Spot Light', 'description' => 'Chandelier kristal dan lampu sorot profesional.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep art deco glamour dengan palet hitam dan emas, altar geometris, dan live orchestra untuk resepsi mewah di Jakarta.',
            ],
            [
                'slug' => 'pastel-dream-bandung',
                'title' => 'Pastel Dream Bandung',
                'theme' => 'Pastel & Dreamy',
                'category_label' => 'RESEPSI PASTEL',
                'origin_label' => 'Bandung',
                'palette_name' => 'Pastel Pink & Lavender',
                'color_palette' => ['#FFB6C1', '#E6E6FA', '#FFF0F5'],
                'estimated_budget' => 'Rp 28jt - 45jt',
                'info_highlights' => [
                    ['label' => 'DURASI ACARA', 'value' => '± 4 Jam'],
                    ['label' => 'WAKTU IDEAL', 'value' => 'Sore / Golden Hour'],
                    ['label' => 'AREA PROSESI', 'value' => 'Garden / Courtyard'],
                    ['label' => 'KAPASITAS', 'value' => '100 - 200 Tamu'],
                ],
                'ritual_steps' => [
                    ['phase_label' => 'TAHAP AWAL • 30 MENIT', 'title' => 'Penyambutan dengan Balon Pastel', 'description' => 'Tamu disambut dengan balon pastel dan welcome drink.', 'meaning' => 'Suasana ceria dan dreamy.', 'is_highlighted' => false],
                    ['phase_label' => 'INTI ACARA • 60 MENIT', 'title' => 'Akad di Altar Bunga Pastel', 'description' => 'Prosesi akad di altar bunga pastel dan kain tulle.', 'meaning' => 'Kelembutan dan keindahan.', 'is_highlighted' => true],
                    ['phase_label' => 'RESEPSI • 90 MENIT', 'title' => 'Jamuan Dessert & Foto', 'description' => 'Jamuan dessert table dan sesi foto di taman.', 'meaning' => 'Perayaan manis penuh warna.', 'is_highlighted' => false],
                ],
                'equipment_items' => [
                    ['title' => 'Altar Bunga Pastel', 'description' => 'Altar dengan bunga pastel dan kain tulle.', 'status_label' => 'BUNGA SEGAR'],
                    ['title' => 'Dessert Table & Kursi', 'description' => 'Meja dessert dan kursi pastel untuk 150 tamu.', 'status_label' => 'SIAP 150 KURSI'],
                    ['title' => 'String Lights & Balon', 'description' => 'String lights dan balon pastel untuk suasana dreamy.', 'status_label' => 'TERMASUK INSTALASI'],
                ],
                'content' => 'Konsep pastel dreamy dengan palet pink dan lavender, altar bunga pastel, dan dessert table untuk resepsi manis di Bandung.',
            ],
        ];

        foreach ($inspirations as $data) {
            $imgPath = $this->createDemoPublicImage("inspirations/demo_{$data['slug']}.png", $data['title']);

            $insp = Inspiration::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'created_by' => $admin->id,
                    'title' => $data['title'],
                    'theme' => $data['theme'],
                    'category_label' => $data['category_label'],
                    'origin_label' => $data['origin_label'] ?? null,
                    'palette_name' => $data['palette_name'],
                    'color_palette' => $data['color_palette'],
                    'curator_name' => 'Sakura Wedding Organizer',
                    'estimated_budget' => $data['estimated_budget'],
                    'info_highlights' => $data['info_highlights'] ?? null,
                    'ritual_steps' => $data['ritual_steps'] ?? null,
                    'equipment_items' => $data['equipment_items'] ?? null,
                    'content' => $data['content'],
                    'status' => 'published',
                ]
            );

            if ($insp->images()->count() === 0) {
                $insp->images()->create([
                    'image_path' => $imgPath,
                    'is_cover' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }

    private function seedCostBreakdowns(Package $package): void
    {
        if ($package->costBreakdowns()->count() > 0) {
            return;
        }

        $base = max(1, (int) $package->base_price);
        $items = [
            ['item_name' => 'Sewa Venue & Koordinasi WO', 'pos_key' => 'venue', 'ratio' => 0.30, 'desc' => 'Lokasi acara dan tim koordinator hari-H'],
        ];

        if ($package->has_catering) {
            $items[] = ['item_name' => 'Paket Katering & Jamuan Tamu', 'pos_key' => 'katering', 'ratio' => 0.35, 'desc' => 'Menu prasmanan & pondokan tamu'];
        }
        if ($package->has_decoration) {
            $items[] = ['item_name' => 'Dekorasi Pelaminan & Tata Cahaya', 'pos_key' => 'dekorasi', 'ratio' => 0.20, 'desc' => 'Pelaminan, bunga segar, dan lighting'];
        }
        if ($package->has_documentation) {
            $items[] = ['item_name' => 'Dokumentasi Foto & Video Sinematik', 'pos_key' => 'dokumentasi', 'ratio' => 0.10, 'desc' => 'Fotografer, videografer, & album'];
        }

        $usedRatio = array_sum(array_column($items, 'ratio'));
        $remRatio = max(0.05, round(1.0 - $usedRatio, 2));
        $items[] = ['item_name' => 'Perlengkapan & Administrasi Acara', 'pos_key' => 'lainnya', 'ratio' => $remRatio, 'desc' => 'Rundown, technical meeting, dan kru pendukung'];

        foreach ($items as $idx => $item) {
            $package->costBreakdowns()->create([
                'item_name' => $item['item_name'],
                'pos_key' => $item['pos_key'],
                'description' => $item['desc'],
                'estimated_price' => (int) round($base * $item['ratio']),
                'sort_order' => $idx + 1,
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

    private function createDemoPublicImage(string $path, string $label = 'Sakura Wedding'): string
    {
        if (!Storage::disk('public')->exists($path) || Storage::disk('public')->size($path) < 200) {
            if (function_exists('imagecreatetruecolor')) {
                $w = 800;
                $h = 500;
                $img = imagecreatetruecolor($w, $h);
                $bg = imagecolorallocate($img, 245, 226, 208); // peach/cream
                $accent = imagecolorallocate($img, 139, 106, 79); // brown
                $border = imagecolorallocate($img, 219, 191, 166);
                $text = imagecolorallocate($img, 74, 53, 37); // darkbrown

                imagefilledrectangle($img, 0, 0, $w, $h, $bg);
                imagefilledrectangle($img, 24, 24, $w - 24, $h - 24, imagecolorallocate($img, 250, 246, 241));
                imagerectangle($img, 24, 24, $w - 24, $h - 24, $border);
                imagefilledrectangle($img, 24, 24, $w - 24, 34, $accent);

                $title = 'SAKURA WEDDING';
                imagestring($img, 5, (int) (($w - strlen($title) * 9) / 2), 205, $title, $accent);
                $sub = substr($label, 0, 50);
                imagestring($img, 4, (int) (($w - strlen($sub) * 8) / 2), 245, $sub, $text);

                ob_start();
                imagepng($img);
                $png = ob_get_clean();
                imagedestroy($img);
            } else {
                $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
            }

            Storage::disk('public')->put($path, $png);
        }

        return $path;
    }
}
