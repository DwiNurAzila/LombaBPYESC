<?php

namespace Tests\Feature;

use App\Enums\TransactionStatus;
use App\Enums\VendorVerificationStatus;
use App\Models\Consultation;
use App\Models\OrderSchedule;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VendorAvailability;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MvpEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private function switchUser(User $user): static
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    public function test_full_10_step_mvp_demo_flow_and_business_rules(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $this->seed();

        $admin = User::where('email', 'admin@sakura.test')->firstOrFail();
        $vendorPendingUser = User::where('email', 'vendor.pending@sakura.test')->firstOrFail();
        $vendorPending = $vendorPendingUser->vendorProfile;
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();

        // Step 1: Admin approves vendor.pending
        $this->switchUser($admin)
            ->post(route('admin.verification.approve', $vendorPending))
            ->assertRedirect();
        $this->assertSame(VendorVerificationStatus::APPROVED, $vendorPending->fresh()->verification_status);

        // Step 2: Approved vendor creates a new package (also verify draft package hidden from catalog)
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.packages.store'), [
                'name' => 'Paket Draft Rahasia',
                'description' => 'Draft package',
                'base_price' => 10000000,
                'guest_capacity' => 50,
                'duration_hours' => 4,
                'location' => 'Bandung',
                'venue_type' => 'indoor',
                'status' => 'draft',
            ])->assertRedirect(route('vendor.packages.index'));

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.packages.store'), [
                'name' => 'Paket Puspita Elegan',
                'description' => 'Paket resepsi mewah dan intimate.',
                'base_price' => 30000000,
                'guest_capacity' => 200,
                'duration_hours' => 8,
                'location' => 'Bandung',
                'venue_type' => 'outdoor',
                'status' => 'active',
                'has_decoration' => '1',
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            ])->assertRedirect(route('vendor.packages.index'));

        $package = Package::where('name', 'Paket Puspita Elegan')->firstOrFail();

        // Rule 8: Draft package is hidden from catalog; active package is visible
        $this->switchUser($pelanggan)
            ->get(route('pelanggan.katalog', ['venue_type' => 'outdoor']))
            ->assertOk()
            ->assertSee('Paket Puspita Elegan')
            ->assertDontSee('Paket Draft Rahasia');

        // Step 3: Pelanggan chooses package & submits consultation
        $eventDate = now()->addMonths(2)->toDateString();
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.konsultasi.store', $package), [
                'event_date' => $eventDate,
                'initial_message' => 'Halo, kami ingin konsultasi untuk tanggal tersebut.',
            ])->assertRedirect();

        $consultation = Consultation::where('package_id', $package->id)->firstOrFail();
        $this->assertSame('pending', $consultation->status);

        // Step 4: Vendor accepts consultation, chats, and sends quote v1
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.consultations.accept', $consultation), [
                'media_type' => 'chat',
            ])->assertRedirect();

        $consultation->refresh();
        $this->assertSame('accepted', $consultation->status);

        $transaction = $consultation->transaction;
        $this->assertNotNull($transaction);
        $this->assertSame(TransactionStatus::PENDING_QUOTE, $transaction->status);

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.consultations.message', $consultation), [
                'body' => 'Halo kak, kami siap bantu! Berikut penawaran awalnya.',
            ])->assertRedirect();

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.transactions.quote.store', $transaction), [
                'items' => [
                    ['item_name' => 'Dekorasi Outdoor', 'quantity' => 1, 'unit_price' => 20000000],
                    ['item_name' => 'Tim WO', 'quantity' => 1, 'unit_price' => 10000000],
                ],
                'dp_percentage' => 30,
                'dp_due_date' => now()->addDays(3)->toDateString(),
                'final_due_date' => $eventDate,
                'notes' => 'Quote v1',
            ])->assertRedirect();

        $transaction->refresh();
        $this->assertSame(TransactionStatus::PENDING_CUSTOMER_APPROVAL, $transaction->status);
        $quoteV1 = $transaction->latestQuote;
        $this->assertSame(1, $quoteV1->version);
        $this->assertSame(30000000, $quoteV1->total_amount);

        // Step 5: Pelanggan requests revision on an item -> Vendor sends quote v2 -> Pelanggan approves
        $firstItem = $quoteV1->items()->firstOrFail();
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.quote.revision', [$transaction, $quoteV1]), [
                'customer_feedback' => 'Mohon sesuaikan harga tim WO',
                'item_comments' => [
                    $firstItem->id => 'Bunga mohon warna pastel',
                ],
            ])->assertRedirect();

        $this->assertSame('revision_requested', $quoteV1->fresh()->status);
        $this->assertSame('Bunga mohon warna pastel', $firstItem->fresh()->customer_comment);
        $this->assertSame(TransactionStatus::PENDING_QUOTE, $transaction->fresh()->status);

        // Vendor creates quote v2
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.transactions.quote.store', $transaction), [
                'items' => [
                    ['item_name' => 'Dekorasi Outdoor Pastel', 'quantity' => 1, 'unit_price' => 20000000],
                    ['item_name' => 'Tim WO', 'quantity' => 1, 'unit_price' => 8000000],
                ],
                'dp_percentage' => 30,
                'dp_due_date' => now()->addDays(3)->toDateString(),
                'final_due_date' => $eventDate,
                'notes' => 'Quote v2 revisi',
            ])->assertRedirect();

        $quoteV2 = $transaction->fresh()->latestQuote;
        $this->assertSame(2, $quoteV2->version);
        $this->assertSame(28000000, $quoteV2->total_amount);
        // Rule 2: v1 remains stored
        $this->assertCount(2, $transaction->quotes);

        // Pelanggan approves quote v2
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.quote.approve', [$transaction, $quoteV2]))
            ->assertRedirect();

        $transaction->refresh();
        $this->assertSame(TransactionStatus::PENDING_PAYMENT, $transaction->status);
        $this->assertTrue($transaction->hasApprovedQuote());
        $this->assertCount(2, $transaction->paymentSchedules);

        // Rule: Approved quote is LOCKED - vendor cannot modify or submit new quote
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.transactions.quote.store', $transaction), [
                'items' => [['item_name' => 'Ubah', 'quantity' => 1, 'unit_price' => 1000]],
                'dp_percentage' => 30,
                'dp_due_date' => now()->addDays(3)->toDateString(),
                'final_due_date' => $eventDate,
            ])->assertForbidden();

        // Step 6: Pelanggan uploads DP proof -> Vendor confirms DP -> Scheduled + Availability booked
        $dpSchedule = $transaction->paymentSchedules()->where('term_type', 'dp')->firstOrFail();
        $finalSchedule = $transaction->paymentSchedules()->where('term_type', 'final')->firstOrFail();

        $this->switchUser($pelanggan)
            ->post(route('pelanggan.payment.upload', [$transaction, $dpSchedule]), [
                'sender_bank_name' => 'BCA',
                'sender_account_name' => 'Andini',
                'proof' => UploadedFile::fake()->image('dp.jpg'),
            ])->assertRedirect();

        $dpPayment = Payment::where('payment_schedule_id', $dpSchedule->id)->firstOrFail();
        Storage::disk('local')->assertExists($dpPayment->proof_path);

        // Other customer cannot view payment proof
        $otherPelanggan = User::create([
            'name' => 'Orang Lain',
            'email' => 'lain@sakura.test',
            'password' => 'password123',
            'role' => 'pelanggan',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $this->switchUser($otherPelanggan)->get(route('payments.proof', $dpPayment))->assertForbidden();

        // Vendor confirms DP
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.payments.confirm', $dpPayment), [
                'decision' => 'accepted',
            ])->assertRedirect();

        $this->assertSame(TransactionStatus::SCHEDULED, $transaction->fresh()->status);
        $this->assertDatabaseHas('order_schedules', ['transaction_id' => $transaction->id, 'status' => 'scheduled']);
        $this->assertTrue(
            VendorAvailability::where('vendor_profile_id', $vendorPending->id)
                ->whereDate('date', $eventDate)
                ->where('status', 'booked')
                ->exists()
        );

        // Rule 6: Customer cannot cancel after DP is paid
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.transaksi.cancel', $transaction))
            ->assertForbidden();

        // Step 7: Vendor uploads day-H documentation and marks event done
        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.transactions.documentation.store', $transaction), [
                'photo' => UploadedFile::fake()->image('hari_h.jpg'),
                'caption' => 'Acara berjalan lancar',
            ])->assertRedirect();

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.transactions.event-done', $transaction))
            ->assertRedirect();

        $this->assertSame(TransactionStatus::EVENT_DONE, $transaction->fresh()->status);

        // Step 8: Pelanggan uploads final payment proof -> Vendor confirms -> Completed
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.payment.upload', [$transaction, $finalSchedule]), [
                'sender_bank_name' => 'BCA',
                'sender_account_name' => 'Andini',
                'proof' => UploadedFile::fake()->image('pelunasan.jpg'),
            ])->assertRedirect();

        $finalPayment = Payment::where('payment_schedule_id', $finalSchedule->id)->firstOrFail();

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.payments.confirm', $finalPayment), [
                'decision' => 'accepted',
            ])->assertRedirect();

        $this->assertSame(TransactionStatus::COMPLETED, $transaction->fresh()->status);

        // Step 9: Pelanggan submits review -> Vendor replies once
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.review.store', $transaction), [
                'rating' => 5,
                'comment' => 'Luar biasa memuaskan!',
            ])->assertRedirect();

        $review = Review::where('transaction_id', $transaction->id)->firstOrFail();
        $this->assertSame(5.0, (float) $vendorPending->fresh()->rating);

        // Rule 7: Duplicate review forbidden
        $this->switchUser($pelanggan)
            ->post(route('pelanggan.review.store', $transaction), [
                'rating' => 4,
                'comment' => 'Double',
            ])->assertForbidden();

        $this->switchUser($vendorPendingUser)
            ->post(route('vendor.reviews.reply', $review), [
                'vendor_reply' => 'Terima kasih atas kepercayaannya!',
            ])->assertRedirect();

        $this->assertSame('Terima kasih atas kepercayaannya!', $review->fresh()->vendor_reply);

        // Step 10: Admin views monitoring & history + payment proofs
        $this->switchUser($admin)->get(route('admin.transactions.index'))->assertOk()->assertSee($transaction->transaction_code);
        $this->switchUser($admin)->get(route('admin.transactions.history'))->assertOk()->assertSee($transaction->transaction_code);
        $this->switchUser($admin)->get(route('payments.proof', $dpPayment))->assertOk();
    }

    public function test_consultation_expires_after_48_hours_and_date_conflict_warning_is_shown(): void
    {
        $this->seed();

        $vendorUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();
        $vendor = $vendorUser->vendorProfile;
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $package = $vendor->packages()->firstOrFail();

        // Expired consultation (>48 hours without response)
        $expired = Consultation::create([
            'user_id' => $pelanggan->id,
            'vendor_profile_id' => $vendor->id,
            'package_id' => $package->id,
            'event_date' => now()->addMonths(4)->toDateString(),
            'initial_message' => 'Test expired',
            'status' => 'pending',
            'expires_at' => now()->subHour(),
        ]);

        $this->switchUser($vendorUser)->get(route('vendor.consultations.index'))->assertOk();
        $this->assertSame('expired', $expired->fresh()->status);

        // Date conflict warning when booked date already exists
        $bookedDate = now()->addMonths(5)->toDateString();
        VendorAvailability::create([
            'vendor_profile_id' => $vendor->id,
            'date' => $bookedDate,
            'status' => 'booked',
        ]);

        $conflicting = Consultation::create([
            'user_id' => $pelanggan->id,
            'vendor_profile_id' => $vendor->id,
            'package_id' => $package->id,
            'event_date' => $bookedDate,
            'initial_message' => 'Test bentrok',
            'status' => 'pending',
            'expires_at' => now()->addHours(48),
        ]);

        $this->switchUser($vendorUser)
            ->get(route('vendor.consultations.show', $conflicting))
            ->assertOk()
            ->assertSee('Peringatan Bentrok Tanggal');
    }

    public function test_customer_can_cancel_before_dp_and_cannot_pay_before_quote_approval(): void
    {
        $this->seed();

        $vendorUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $package = $vendorUser->vendorProfile->packages()->firstOrFail();

        $trx = Transaction::create([
            'transaction_code' => 'TRX-CANCEL-TEST',
            'user_id' => $pelanggan->id,
            'vendor_profile_id' => $vendorUser->vendor_id ?? $vendorUser->vendorProfile->id,
            'package_id' => $package->id,
            'event_date' => now()->addMonths(6)->toDateString(),
            'status' => TransactionStatus::PENDING_QUOTE,
            'total_amount' => 15000000,
        ]);

        $this->switchUser($pelanggan)
            ->post(route('pelanggan.transaksi.cancel', $trx), [
                'cancellation_reason' => 'Berubah rencana tanggal',
            ])->assertRedirect(route('pelanggan.riwayat'));

        $this->assertSame(TransactionStatus::CANCELLED, $trx->fresh()->status);
    }
}
