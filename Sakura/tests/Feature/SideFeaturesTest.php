<?php

namespace Tests\Feature;

use App\Enums\TransactionStatus;
use App\Models\AppNotification;
use App\Models\AuditLog;
use App\Models\CalculatorLog;
use App\Models\Cancellation;
use App\Models\Contract;
use App\Models\Dispute;
use App\Models\Inspiration;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\PackageTakedown;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\Plan;
use App\Models\Refund;
use App\Models\RescheduleRequest;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VendorAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SideFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function switchUser(User $user): static
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    public function test_p1_calculator_rounding_warning_and_pdf(): void
    {
        $this->seed();
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();

        // Check config sums to 100%
        foreach (config('sakura_calculator.allocations') as $type => $items) {
            $this->assertSame(100, collect($items)->sum('percentage'), "Sum for {$type} must be 100%");
        }

        // Odd budget triggers rounding absorbed into 'other' + low per-guest warning
        $this->switchUser($pelanggan)->post(route('pelanggan.kalkulator.calculate'), [
            'budget' => 10000003,
            'venue_type' => 'indoor',
            'guest_count' => 300,
        ])->assertRedirect(route('pelanggan.kalkulator'));

        $log = CalculatorLog::where('user_id', $pelanggan->id)->latest()->firstOrFail();
        $breakdownSum = collect($log->result_json['breakdown'])->sum('amount');
        $this->assertSame(10000003, $breakdownSum);
        $this->assertNotNull($log->result_json['warning']);

        $pdfResponse = $this->switchUser($pelanggan)->get(route('pelanggan.kalkulator.pdf', $log));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_p1_comparator_inspiration_and_notifications(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $packages = Package::catalogVisible()->take(2)->get();

        // Comparator with needs gives recommendation badge
        $this->switchUser($pelanggan)->get(route('pelanggan.pembanding', [
            'package_a' => $packages[0]->id,
            'package_b' => $packages[1]->id,
            'budget' => 30000000,
            'guest_count' => 100,
            'venue_type' => 'indoor',
        ]))->assertOk()->assertSee('Rekomendasi');

        // Admin creates inspiration with watermarked image
        $this->switchUser($admin)->post(route('admin.inspirations.store'), [
            'title' => 'Konsep Adat Sunda Modern',
            'theme' => 'Sunda Modern',
            'content' => 'Inspirasi dekorasi bernuansa putih & perak.',
            'status' => 'published',
            'images' => [UploadedFile::fake()->image('sunda.png', 400, 300)],
        ])->assertRedirect();

        $insp = Inspiration::where('title', 'Konsep Adat Sunda Modern')->firstOrFail();
        $this->assertCount(1, $insp->images);
        Storage::disk('public')->assertExists($insp->images->first()->image_path);

        $this->switchUser($pelanggan)
            ->get(route('pelanggan.inspirasi.index', ['theme' => 'Sunda Modern']))
            ->assertOk()
            ->assertSee('Konsep Adat Sunda Modern');

        // Due reminder notification H-3
        $trx = Transaction::firstOrFail();
        PaymentSchedule::create([
            'transaction_id' => $trx->id,
            'term_name' => 'Test Reminder',
            'term_type' => 'custom',
            'amount' => 1000000,
            'due_date' => now()->addDays(3)->toDateString(),
            'status' => 'unpaid',
            'sort_order' => 9,
        ]);

        $this->switchUser($pelanggan)->get(route('notifications.index'))->assertOk()->assertSee('Pengingat Jatuh Tempo H-3');
        $notif = AppNotification::where('user_id', $pelanggan->id)->firstOrFail();
        $this->switchUser($pelanggan)->post(route('notifications.read', $notif))->assertRedirect();
        $this->assertNotNull($notif->fresh()->read_at);
    }

    public function test_p2_calendar_contracts_invoices_cancellation_refund_reschedule_moderation_and_review_reports(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();
        $vendorUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();
        $vendor = $vendorUser->vendorProfile;
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $package = $vendor->packages()->firstOrFail();

        // 1. Vendor blocks and unblocks a date on calendar
        $blockDate = now()->addMonths(4)->toDateString();
        $this->switchUser($vendorUser)->post(route('vendor.calendar.block'), [
            'date' => $blockDate,
            'notes' => 'Libur tim',
        ])->assertRedirect();
        $av = VendorAvailability::where('vendor_profile_id', $vendor->id)->whereDate('date', $blockDate)->firstOrFail();
        $this->assertSame('blocked', $av->status);

        $this->switchUser($vendorUser)->delete(route('vendor.calendar.unblock', $av))->assertRedirect();
        $this->assertDatabaseMissing('vendor_availability', ['id' => $av->id]);

        // 2. Consultation accept -> date held -> quote approved -> Contract & Invoice PDFs
        $eventDate = now()->addMonths(5)->toDateString();
        $this->switchUser($pelanggan)->post(route('pelanggan.konsultasi.store', $package), [
            'event_date' => $eventDate,
            'initial_message' => 'Konsultasi side fitur',
        ])->assertRedirect();

        $trx = Transaction::latest('id')->first(); // none yet until accepted
        $consultation = \App\Models\Consultation::latest('id')->firstOrFail();

        $this->switchUser($vendorUser)->post(route('vendor.consultations.accept', $consultation), [
            'media_type' => 'chat',
        ])->assertRedirect();

        $this->assertTrue(VendorAvailability::where('vendor_profile_id', $vendor->id)->whereDate('date', $eventDate)->where('status', 'held')->exists());

        $trx = $consultation->fresh()->transaction;
        $this->switchUser($vendorUser)->post(route('vendor.transactions.quote.store', $trx), [
            'items' => [['item_name' => 'Paket Utama', 'quantity' => 1, 'unit_price' => 20000000]],
            'dp_percentage' => 30,
            'retention_percentage' => 10,
            'dp_due_date' => now()->addDays(5)->toDateString(),
            'final_due_date' => $eventDate,
        ])->assertRedirect();

        $quote = $trx->fresh()->latestQuote;
        $this->switchUser($pelanggan)->post(route('pelanggan.quote.approve', [$trx, $quote]))->assertRedirect();

        $contract = Contract::where('transaction_id', $trx->id)->firstOrFail();
        $this->assertCount(3, Invoice::where('transaction_id', $trx->id)->get());

        $this->switchUser($pelanggan)->get(route('documents.contract.pdf', $trx))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $invoice = $trx->invoices()->firstOrFail();
        $this->switchUser($pelanggan)->get(route('documents.invoice.pdf', $invoice))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Pay DP -> booked
        $dpSchedule = $trx->paymentSchedules()->where('term_type', 'dp')->firstOrFail();
        $this->switchUser($pelanggan)->post(route('pelanggan.payment.upload', [$trx, $dpSchedule]), [
            'sender_bank_name' => 'BCA',
            'sender_account_name' => 'Andini',
            'proof' => UploadedFile::fake()->image('dp.jpg'),
        ])->assertRedirect();

        $dpPayment = Payment::where('payment_schedule_id', $dpSchedule->id)->firstOrFail();
        $this->switchUser($vendorUser)->post(route('vendor.payments.confirm', $dpPayment), ['decision' => 'accepted'])->assertRedirect();
        $this->assertTrue(VendorAvailability::where('vendor_profile_id', $vendor->id)->whereDate('date', $eventDate)->where('status', 'booked')->exists());

        // 3. Reschedule 1x free
        $newDate = now()->addMonths(6)->toDateString();
        $this->switchUser($pelanggan)->post(route('pelanggan.reschedule.request', $trx), [
            'new_event_date' => $newDate,
            'reason' => 'Menyesuaikan jadwal keluarga',
        ])->assertRedirect();

        $reschedule = RescheduleRequest::where('transaction_id', $trx->id)->firstOrFail();
        $this->switchUser($vendorUser)->post(route('vendor.reschedules.respond', $reschedule), [
            'decision' => 'approved',
        ])->assertRedirect();
        $this->assertSame($newDate, $trx->fresh()->event_date->toDateString());

        // 4. Cancel after DP -> Refund flow
        $this->switchUser($pelanggan)->post(route('pelanggan.transaksi.cancel-after-dp', $trx), [
            'reason' => 'Acara dibatalkan',
        ])->assertRedirect();

        $cancellation = Cancellation::where('transaction_id', $trx->id)->firstOrFail();
        $this->assertGreaterThan(0, $cancellation->refund_amount);
        $refund = Refund::where('cancellation_id', $cancellation->id)->firstOrFail();

        $this->switchUser($vendorUser)->post(route('vendor.refunds.proof', $refund), [
            'proof' => UploadedFile::fake()->image('refund.jpg'),
        ])->assertRedirect();
        $this->switchUser($pelanggan)->post(route('pelanggan.refund.confirm', $refund))->assertRedirect();
        $this->assertSame('confirmed', $refund->fresh()->status);

        // 5. Tiered moderation: warn -> appeal -> takedown -> restore
        $this->switchUser($admin)->post(route('admin.packages.warn', $package), ['reason' => 'Perbaiki deskripsi'])->assertRedirect();
        $this->switchUser($vendorUser)->post(route('vendor.packages.appeal', $package), ['vendor_appeal' => 'Sudah diperbaiki'])->assertRedirect();
        $this->switchUser($admin)->post(route('admin.packages.takedown', $package), ['takedown_reason' => 'Melanggar aturan'])->assertRedirect();
        $this->assertTrue($package->fresh()->is_taken_down);
        $this->switchUser($admin)->post(route('admin.packages.restore', $package))->assertRedirect();
        $this->assertFalse($package->fresh()->is_taken_down);
        $this->assertGreaterThanOrEqual(4, PackageTakedown::where('package_id', $package->id)->count());

        // 6. Review report & hide review
        $review = Review::firstOrFail();
        $this->switchUser($vendorUser)->post(route('reviews.report', $review), ['reason' => 'Komentar tidak pantas'])->assertRedirect();
        $report = ReviewReport::where('review_id', $review->id)->firstOrFail();
        $this->switchUser($admin)->post(route('admin.reviews.reports.resolve', $report), ['action' => 'hide'])->assertRedirect();
        $this->assertTrue($review->fresh()->is_hidden);
    }

    public function test_p3_disputes_system_settings_audit_logs_and_monetization(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $trx = Transaction::firstOrFail();

        // 1. Dispute + evidence + Admin resolution
        $this->switchUser($pelanggan)->post(route('disputes.store', $trx), [
            'title' => 'Ketidaksesuaian dekorasi',
            'description' => 'Jumlah bunga tidak sesuai rincian.',
            'evidence' => UploadedFile::fake()->image('bukti.jpg'),
            'evidence_description' => 'Foto lokasi',
        ])->assertRedirect();

        $dispute = Dispute::where('transaction_id', $trx->id)->firstOrFail();
        $this->switchUser($admin)->post(route('admin.disputes.resolve', $dispute), [
            'status' => 'resolved_customer',
            'admin_decision' => 'Vendor wajib memberi kompensasi.',
        ])->assertRedirect();
        $this->assertSame('resolved_customer', $dispute->fresh()->status);

        // 2. System Settings & Audit Logs
        $this->switchUser($admin)->post(route('admin.settings.update'), [
            'min_dp_percentage' => 25,
            'bad_rating_threshold' => 2.5,
            'held_expiry_days' => 5,
            'vendor_response_hours' => 48,
            'grace_period_days' => 3,
            'two_way_completion_required' => '0',
            'free_package_quota' => 5,
        ])->assertRedirect();
        $this->assertSame('25', SystemSetting::getValue('min_dp_percentage'));
        $this->assertGreaterThan(0, AuditLog::count());

        // 3. Monetization / Plan subscription
        $plusPlan = Plan::where('slug', 'pelanggan-plus')->firstOrFail();
        $this->switchUser($pelanggan)->post(route('plans.subscribe', $plusPlan), [
            'proof' => UploadedFile::fake()->image('sub.jpg'),
        ])->assertRedirect();

        $platformPay = \App\Models\PlatformPayment::where('user_id', $pelanggan->id)->firstOrFail();
        $this->switchUser($admin)->post(route('admin.subscriptions.verify', $platformPay), [
            'decision' => 'verified',
        ])->assertRedirect();

        $this->assertSame('active', $pelanggan->fresh()->activeSubscription()?->status);
    }

    public function test_admin_sidebar_tabs_badges_and_feature_flags(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();

        // Sidebar items <= 7 and tabbed routes render 200
        $this->assertCount(7, \App\Services\AdminBadgeService::sidebarItems());

        $response = $this->switchUser($admin)->get(route('admin.dashboard'));
        $response->assertOk()
            ->assertSee('Overview')
            ->assertSee('Validasi Vendor')
            ->assertSee('Transaksi')
            ->assertSee('Moderasi')
            ->assertSee('Inspirasi')
            ->assertSee('Pengguna')
            ->assertSee('Sistem')
            ->assertSee('admin-profile-dropdown')
            ->assertSee(route('notifications.index'));

        foreach ([
            route('admin.transactions.index'),
            route('admin.transactions.history'),
            route('admin.disputes.index'),
            route('admin.packages.index'),
            route('admin.reviews.reports'),
            route('admin.settings.index'),
            route('admin.documents.index'),
            route('admin.maintenance.index'),
            route('admin.audit-logs.index'),
            route('admin.subscriptions.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Disabling one tab hides only that tab
        config(['sakura_admin.features.disputes' => false]);
        $this->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Monitoring')
            ->assertSee('Riwayat')
            ->assertDontSee(route('admin.disputes.index'));

        // Disabling all tabs of Moderasi hides the Moderasi sidebar item
        config([
            'sakura_admin.features.package_moderation' => false,
            'sakura_admin.features.review_reports' => false,
        ]);
        $sidebarLabels = array_column(\App\Services\AdminBadgeService::sidebarItems(), 'label');
        $this->assertNotContains('Moderasi', $sidebarLabels);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('title="Moderasi"', false);
    }

    public function test_admin_inspiration_color_palette_crud_and_customer_filtering(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();

        $this->switchUser($admin)->post(route('admin.inspirations.store'), [
            'title' => 'Pelaminan Dusty Rose Romantis',
            'theme' => 'Muslim Elegance',
            'category_label' => 'DEKORASI AKAD INDOOR',
            'palette_name' => 'Dusty Rose & Soft Mocha',
            'color_palette' => ['#B8868A', '#7D5C58', '#F2DFDD'],
            'curator_name' => 'Atelier Sakura Studio',
            'estimated_budget' => 'Rp 30jt - 45jt',
            'content' => 'Dekorasi lembut bertema dusty rose.',
            'status' => 'published',
            'images' => [UploadedFile::fake()->image('rose.jpg', 800, 600)],
        ])->assertRedirect();

        $insp = Inspiration::where('title', 'Pelaminan Dusty Rose Romantis')->firstOrFail();
        $this->assertSame('Dusty Rose & Soft Mocha', $insp->palette_name);
        $this->assertSame(['#B8868A', '#7D5C58', '#F2DFDD'], $insp->color_palette);

        $this->switchUser($admin)->put(route('admin.inspirations.update', $insp), [
            'title' => 'Pelaminan Dusty Rose Premium',
            'theme' => 'Muslim Elegance',
            'category_label' => 'DEKORASI AKAD INDOOR',
            'origin_label' => 'Jakarta Selatan',
            'palette_name' => 'Dusty Rose & Soft Mocha',
            'color_palette' => ['#A16A70', '#6E4F4B', '#F4E4E2'],
            'curator_name' => 'Atelier Sakura Studio',
            'estimated_budget' => 'Rp 32jt - 48jt',
            'info_highlights' => [
                ['label' => 'DURASI', 'value' => '120 Menit'],
                ['label' => 'LOKASI', 'value' => 'Ballroom Hotel'],
            ],
            'ritual_steps' => [
                [
                    'phase_label' => 'TAHAP AWAL',
                    'title' => 'Prosesi Kedatangan Mempelai',
                    'description' => 'Mempelai memasuki ruangan dengan iringan musik akustik.',
                    'meaning' => 'Awal penyatuan dua keluarga.',
                    'is_highlighted' => true,
                ],
            ],
            'equipment_items' => [
                [
                    'title' => 'Backdrop Pelaminan Rose',
                    'description' => 'Rangkaian bunga mawar segar dan kain draping.',
                    'status_label' => 'TERSEDIA PAKET',
                ],
            ],
            'content' => 'Dekorasi premium bertema dusty rose.',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame(['#A16A70', '#6E4F4B', '#F4E4E2'], $insp->fresh()->color_palette);
        $this->assertSame('Jakarta Selatan', $insp->fresh()->origin_label);
        $this->assertCount(1, $insp->fresh()->ritual_steps);
        $this->assertCount(1, $insp->fresh()->equipment_items);

        $this->switchUser($pelanggan)
            ->get(route('pelanggan.inspirasi.index', ['palette' => 'Dusty Rose & Soft Mocha']))
            ->assertOk()
            ->assertSee('Pelaminan Dusty Rose Premium')
            ->assertSee('#A16A70')
            ->assertSee('Rp 32jt - 48jt');

        $this->get(route('pelanggan.inspirasi.show', $insp))
            ->assertOk()
            ->assertSee('Dusty Rose &amp; Soft Mocha', false)
            ->assertSee('Prosesi Kedatangan Mempelai')
            ->assertSee('Backdrop Pelaminan Rose')
            ->assertSee('Jakarta Selatan');
    }
}
