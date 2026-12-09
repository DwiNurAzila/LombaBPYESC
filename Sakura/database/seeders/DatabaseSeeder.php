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

        // 4. Akun Vendor Approved + 3 Paket Lengkap Berfoto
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
        $bannerPath = $this->createDemoPublicImage('vendors/demo_banner.png', 'Sekar Jagad Organizer');

        $vendorApprovedProfile = VendorProfile::updateOrCreate(
            ['user_id' => $vendorApprovedUser->id],
            [
                'brand_name' => 'Sekar Jagad Wedding Organizer',
                'address' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
                'description' => 'Wedding organizer profesional spesialis pernikahan adat Jawa & modern intimate.',
                'logo_path' => $logoPath,
                'cover_url' => $bannerPath,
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

            $photoSpecs = [
                ['suffix' => 'cover', 'caption' => 'Tampak Utama ' . $package->name, 'is_cover' => true],
                ['suffix' => 'pelaminan', 'caption' => 'Area Pelaminan & Dekorasi Bunga Segar', 'is_cover' => false],
                ['suffix' => 'tamu', 'caption' => 'Penataan Meja & Area Tamu VIP', 'is_cover' => false],
                ['suffix' => 'lighting', 'caption' => 'Tata Cahaya & Suasana Acara', 'is_cover' => false],
                ['suffix' => 'momen', 'caption' => 'Dokumentasi Momen Spesial Pengantin', 'is_cover' => false],
            ];

            if ($package->images()->count() < 4) {
                $existingCount = $package->images()->count();
                $hasCover = $package->images()->where('is_cover', true)->exists();

                foreach ($photoSpecs as $idx => $spec) {
                    if ($idx === 0 && $existingCount > 0) {
                        $existingImg = $package->images()->first();
                        if ($existingImg && empty($existingImg->thumbnail_url)) {
                            $thumb = $uploader->ensureThumbnailForStoredImage(
                                $existingImg->image_path,
                                "packages/thumbs/demo_{$imageKey}_0.png"
                            );
                            $existingImg->update([
                                'thumbnail_url' => $thumb,
                                'caption' => $existingImg->caption ?? $spec['caption'],
                                'is_cover' => true,
                            ]);
                        }
                        continue;
                    }

                    $imgPath = $this->createDemoPublicImage(
                        "packages/demo_{$imageKey}_{$spec['suffix']}.png",
                        $package->name . ' #' . ($idx + 1)
                    );
                    $thumbPath = $uploader->ensureThumbnailForStoredImage(
                        $imgPath,
                        "packages/thumbs/demo_{$imageKey}_{$spec['suffix']}.png"
                    );

                    $package->images()->create([
                        'image_path' => $imgPath,
                        'thumbnail_url' => $thumbPath,
                        'caption' => $spec['caption'],
                        'is_cover' => !$hasCover && $idx === 0,
                        'sort_order' => $idx,
                    ]);
                    $package->galleries()->create([
                        'file_path' => $imgPath,
                        'type' => 'image',
                    ]);
                    $hasCover = true;
                }
            }

            if ($package->facilities()->count() === 0) {
                $package->facilities()->create(['name' => 'Tim Wedding Organizer', 'detail' => '6 Kru Profesional', 'sort_order' => 1]);
                $package->facilities()->create(['name' => 'Dekorasi & Tata Cahaya', 'detail' => 'Bunga Segar Pilihan', 'sort_order' => 2]);
            }

            if ($package->costBreakdowns()->count() === 0) {
                $package->costBreakdowns()->create(['item_name' => 'Jasa WO & Koordinator', 'estimated_price' => (int) ($package->base_price * 0.3), 'description' => 'Koordinasi pra-acara dan hari-H', 'sort_order' => 1]);
                $package->costBreakdowns()->create(['item_name' => 'Dekorasi & Dokumentasi', 'estimated_price' => (int) ($package->base_price * 0.7), 'description' => 'Pelaminan, foto, video', 'sort_order' => 2]);
            }

            if ($package->timelines()->count() === 0) {
                $package->timelines()->create(['phase_title' => 'H-30', 'activity' => 'Technical meeting & finalisasi rundown dengan vendor.', 'sort_order' => 1]);
                $package->timelines()->create(['phase_title' => 'Hari-H', 'activity' => 'Koordinasi penuh akad, resepsi, dan dokumentasi.', 'sort_order' => 2]);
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
                foreach ($albumData['captions'] as $idx => $caption) {
                    $imgPath = $this->createDemoPublicImage(
                        "portfolios/demo_{$albumData['key']}_{$idx}.png",
                        $albumData['title'] . ' #' . ($idx + 1)
                    );
                    $thumbPath = $uploader->ensureThumbnailForStoredImage(
                        $imgPath,
                        "portfolios/thumbs/demo_{$albumData['key']}_{$idx}.png"
                    );

                    $album->images()->create([
                        'image_url' => $imgPath,
                        'thumbnail_url' => $thumbPath,
                        'caption' => $caption,
                        'is_cover' => $idx === 0,
                        'order_index' => $idx,
                    ]);
                }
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

        // 10. Galeri Inspirasi Demo (P1)
        $demoInspirations = [
            [
                'slug' => 'jawa-klasik-elegan',
                'title' => 'Nuansa Jawa Klasik Elegan dengan Sentuhan Melati',
                'theme' => 'Jawa Klasik',
                'content' => 'Perpaduan gebyok ukir kayu jati hangat dengan ronce melati segar dan pencahayaan amber menghadirkan suasana sakral yang abadi.',
                'img' => 'inspirations/demo_jawa.png',
            ],
            [
                'slug' => 'garden-serenity-pastel',
                'title' => 'Taman Terbuka Pastel untuk Resepsi Intimate',
                'theme' => 'Outdoor Garden',
                'content' => 'Konsep meja panjang ala jamuan taman dengan palet warna peach, krem, dan sage green di bawah lampu gantung hangat.',
                'img' => 'inspirations/demo_garden.png',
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
