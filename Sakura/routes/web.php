<?php

use App\Enums\TransactionStatus;
use App\Enums\VendorVerificationStatus;
use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminDisputeController;
use App\Http\Controllers\AdminInspirationController;
use App\Http\Controllers\AdminMaintenanceController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminReviewReportController;
use App\Http\Controllers\AdminSystemSettingController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminVerificationController;
use App\Http\Controllers\AdminVerificationDocumentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\DocumentPdfController;
use App\Http\Controllers\InspirationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TransactionSideController;
use App\Http\Controllers\VendorCalendarController;
use App\Http\Controllers\VendorConsultationController;
use App\Http\Controllers\VendorOnboardingController;
use App\Http\Controllers\VendorPackageController;
use App\Http\Controllers\VendorPortfolioController;
use App\Http\Controllers\VendorTransactionController;
use App\Models\Consultation;
use App\Models\OrderSchedule;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE HALAMAN DEPAN / DASHBOARD PUBLIK (TAMU & SEMUA ROLE)
// ==========================================
Route::middleware(['maintenance', 'active'])->get('/', function () {
    $featuredPackages = Package::catalogVisible()
        ->with(['vendor', 'images', 'galleries'])
        ->latest()
        ->take(3)
        ->get();

    return view('pelanggan.home', compact('featuredPackages'));
})->name('home');

Route::middleware(['maintenance', 'active'])->get('/tentang-kami', [PelangganController::class, 'tentang'])->name('pelanggan.tentang');

// ==========================================
// RUTE AUTENTIKASI (TAMU / GUEST)
// ==========================================
Route::middleware(['maintenance', 'redirect.auth', 'prevent-back'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginPelanggan'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPelanggan']);

    Route::get('/register', [AuthController::class, 'showRegisterPelanggan'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPelanggan']);

    Route::get('/login-vendor', [AuthController::class, 'showLoginVendor'])->name('login.vendor');
    Route::post('/login-vendor', [AuthController::class, 'loginVendor']);
    Route::get('/register-vendor', [AuthController::class, 'showRegisterVendor'])->name('register.vendor');
    Route::post('/register-vendor', [AuthController::class, 'registerVendor']);
});

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware(['guest', 'throttle:5,1'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware(['guest', 'throttle:5,1'])->name('password.update');

Route::get('/email/verify', function () {
    return view('Auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->intended(route('home'));
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'Tautan verifikasi baru telah dikirim.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ==========================================
// RUTE UMUM USER LOGIN (NOTIFIKASI, DOKUMEN PDF, SENGKETA, PAKET LANGGANAN)
// ==========================================
Route::middleware(['maintenance', 'auth', 'active'])->group(function () {
    Route::get('/payments/{payment}/proof', [PaymentProofController::class, 'show'])->name('payments.proof');

    // Notifikasi In-App
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Kontrak & Invoice PDF (Policy: Pelanggan Pemilik, Vendor Pemilik, Admin)
    Route::get('/transaksi/{transaction}/contract', [DocumentPdfController::class, 'showContract'])->name('documents.contract');
    Route::get('/transaksi/{transaction}/contract/pdf', [DocumentPdfController::class, 'downloadContractPdf'])->name('documents.contract.pdf');
    Route::get('/invoices/{invoice}', [DocumentPdfController::class, 'showInvoice'])->name('documents.invoice');
    Route::get('/invoices/{invoice}/pdf', [DocumentPdfController::class, 'downloadInvoicePdf'])->name('documents.invoice.pdf');

    // Bukti Refund & Sengketa
    Route::get('/refunds/{refund}/proof', [TransactionSideController::class, 'showRefundProof'])->name('refunds.proof');
    Route::post('/transaksi/{transaction}/disputes', [DisputeController::class, 'store'])->name('disputes.store');
    Route::post('/disputes/{dispute}/evidences', [DisputeController::class, 'addEvidence'])->name('disputes.evidence');
    Route::get('/disputes/evidences/{evidence}', [DisputeController::class, 'viewEvidence'])->name('disputes.evidence.view');

    // Laporkan Review
    Route::post('/reviews/{review}/report', [TransactionSideController::class, 'reportReview'])->name('reviews.report');

    // Monetisasi (Langganan Paket)
    Route::get('/plans', [SubscriptionController::class, 'index'])->name('plans.index');
    Route::post('/plans/{plan}/subscribe', [SubscriptionController::class, 'subscribe'])->name('plans.subscribe');
});

// ==========================================
// RUTE KHUSUS PELANGGAN
// ==========================================
Route::middleware(['maintenance', 'auth', 'active', 'role:pelanggan'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('pelanggan.dashboard');

    Route::get('/katalog', [PelangganController::class, 'katalog'])->name('pelanggan.katalog');
    Route::get('/katalog/{package}', [PelangganController::class, 'showPackage'])->name('pelanggan.paket.show');
    Route::get('/vendors', [PelangganController::class, 'vendors'])->name('pelanggan.vendors');
    Route::get('/vendors/{vendor}', [PelangganController::class, 'showVendor'])->name('pelanggan.vendors.show');

    // P1: Kalkulator, Pembanding, Inspirasi
    Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('pelanggan.kalkulator');
    Route::post('/kalkulator', [CalculatorController::class, 'calculate'])->name('pelanggan.kalkulator.calculate');
    Route::get('/kalkulator/{log}/pdf', [CalculatorController::class, 'downloadPdf'])->name('pelanggan.kalkulator.pdf');
    Route::get('/kalkulator/{log}', [CalculatorController::class, 'show'])->name('pelanggan.kalkulator.show');

    Route::get('/pembanding', [PelangganController::class, 'pembanding'])->name('pelanggan.pembanding');

    Route::get('/inspirasi', [InspirationController::class, 'index'])->name('pelanggan.inspirasi.index');
    Route::get('/inspirasi/{inspiration}', [InspirationController::class, 'show'])->name('pelanggan.inspirasi.show');

    // Konsultasi & Chat
    Route::get('/konsultasi', [PelangganController::class, 'konsultasi'])->name('pelanggan.konsultasi');
    Route::post('/katalog/{package}/konsultasi', [PelangganController::class, 'storeConsultation'])->name('pelanggan.konsultasi.store');
    Route::get('/konsultasi/{consultation}', [PelangganController::class, 'showConsultation'])->name('pelanggan.konsultasi.show');
    Route::post('/konsultasi/{consultation}/messages', [PelangganController::class, 'sendMessage'])->name('pelanggan.konsultasi.message');

    // Transaksi, Pembayaran, Pembatalan/Refund/Reschedule, Review
    Route::get('/pesanan', [PelangganController::class, 'pesanan'])->name('pelanggan.pesanan');
    Route::get('/riwayat-pesanan', [PelangganController::class, 'riwayatPesanan'])->name('pelanggan.riwayat');
    Route::get('/transaksi/{transaction}', [PelangganController::class, 'showTransaction'])->name('pelanggan.transaksi.show');
    Route::post('/transaksi/{transaction}/quotes/{quote}/approve', [PelangganController::class, 'approveQuote'])->name('pelanggan.quote.approve');
    Route::post('/transaksi/{transaction}/quotes/{quote}/revision', [PelangganController::class, 'requestRevision'])->name('pelanggan.quote.revision');
    Route::post('/transaksi/{transaction}/cancel', [PelangganController::class, 'cancelTransaction'])->name('pelanggan.transaksi.cancel');
    Route::post('/transaksi/{transaction}/cancel-after-dp', [TransactionSideController::class, 'cancelAfterDp'])->name('pelanggan.transaksi.cancel-after-dp');
    Route::post('/refunds/{refund}/confirm', [TransactionSideController::class, 'confirmRefund'])->name('pelanggan.refund.confirm');
    Route::post('/transaksi/{transaction}/reschedule', [TransactionSideController::class, 'requestReschedule'])->name('pelanggan.reschedule.request');
    Route::post('/transaksi/{transaction}/schedules/{schedule}/pay', [PelangganController::class, 'uploadPayment'])->name('pelanggan.payment.upload');
    Route::post('/transaksi/{transaction}/documentation', [TransactionSideController::class, 'uploadCustomerDocumentation'])->name('pelanggan.documentation.store');
    Route::post('/transaksi/{transaction}/confirm-done', [TransactionSideController::class, 'confirmCustomerEventDone'])->name('pelanggan.event-done.confirm');
    Route::post('/transaksi/{transaction}/review', [PelangganController::class, 'storeReview'])->name('pelanggan.review.store');

    Route::get('/pesanan/{booking}', [PelangganController::class, 'showPesanan'])->name('pelanggan.pesanan.show');
});

// ==========================================
// RUTE KHUSUS VENDOR
// ==========================================
Route::middleware(['maintenance', 'auth', 'active', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', function () {
        $vendor = auth()->user()->vendorProfile;
        $newConsultationsCount = $vendor ? Consultation::where('vendor_profile_id', $vendor->id)->where('status', 'pending')->count() : 0;
        $upcomingSchedulesCount = $vendor ? OrderSchedule::where('vendor_profile_id', $vendor->id)->whereIn('status', ['scheduled', 'event_done'])->count() : 0;
        $upcomingSchedules = $vendor ? OrderSchedule::where('vendor_profile_id', $vendor->id)->whereIn('status', ['scheduled', 'event_done'])->with('transaction.user')->orderBy('event_date')->take(5)->get() : collect();

        return view('vendor.dashboard', compact('vendor', 'newConsultationsCount', 'upcomingSchedulesCount', 'upcomingSchedules'));
    })->name('dashboard');

    Route::get('/onboarding', [VendorOnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding', [VendorOnboardingController::class, 'store'])->name('onboarding.store');
    Route::post('/onboarding/branding', [VendorOnboardingController::class, 'updateBranding'])->name('onboarding.branding');
    Route::get('/onboarding/document/{detail}', [VendorOnboardingController::class, 'viewOwnDocument'])->name('onboarding.document');

    Route::middleware('vendor.approved')->group(function () {
        // CRUD Paket, Galeri Foto & Banding Takedown
        Route::get('/packages', [VendorPackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/create', [VendorPackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [VendorPackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/{package}/edit', [VendorPackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{package}', [VendorPackageController::class, 'update'])->name('packages.update');
        Route::delete('/packages/{package}', [VendorPackageController::class, 'destroy'])->name('packages.destroy');
        Route::post('/packages/{package}/appeal', [AdminPackageController::class, 'appeal'])->name('packages.appeal');
        Route::patch('/packages/{package}/images/{image}/cover', [VendorPackageController::class, 'setCover'])->name('packages.images.cover');
        Route::patch('/packages/{package}/images/reorder', [VendorPackageController::class, 'reorderImages'])->name('packages.images.reorder');
        Route::delete('/packages/{package}/images/{image}', [VendorPackageController::class, 'destroyImage'])->name('packages.images.destroy');

        // Tab Portofolio Vendor (Album & Galeri)
        Route::get('/portofolio', [VendorPortfolioController::class, 'index'])->name('portfolios.index');
        Route::get('/portofolio/create', [VendorPortfolioController::class, 'create'])->name('portfolios.create');
        Route::post('/portofolio', [VendorPortfolioController::class, 'store'])->name('portfolios.store');
        Route::get('/portofolio/{portfolio}/edit', [VendorPortfolioController::class, 'edit'])->name('portfolios.edit');
        Route::put('/portofolio/{portfolio}', [VendorPortfolioController::class, 'update'])->name('portfolios.update');
        Route::delete('/portofolio/{portfolio}', [VendorPortfolioController::class, 'destroy'])->name('portfolios.destroy');
        Route::post('/portofolio/{portfolio}/images', [VendorPortfolioController::class, 'uploadImages'])->name('portfolios.images.store');
        Route::patch('/portofolio/{portfolio}/images/{image}/cover', [VendorPortfolioController::class, 'setCover'])->name('portfolios.images.cover');
        Route::delete('/portofolio/{portfolio}/images/{image}', [VendorPortfolioController::class, 'destroyImage'])->name('portfolios.images.destroy');

        // P2: Kalender Ketersediaan Vendor
        Route::get('/kalender', [VendorCalendarController::class, 'index'])->name('calendar.index');
        Route::post('/kalender/block', [VendorCalendarController::class, 'block'])->name('calendar.block');
        Route::delete('/kalender/{availability}', [VendorCalendarController::class, 'unblock'])->name('calendar.unblock');

        // Konsultasi & Chat
        Route::get('/konsultasi', [VendorConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/konsultasi/{consultation}', [VendorConsultationController::class, 'show'])->name('consultations.show');
        Route::post('/konsultasi/{consultation}/accept', [VendorConsultationController::class, 'accept'])->name('consultations.accept');
        Route::post('/konsultasi/{consultation}/reject', [VendorConsultationController::class, 'reject'])->name('consultations.reject');
        Route::post('/konsultasi/{consultation}/messages', [VendorConsultationController::class, 'sendMessage'])->name('consultations.message');

        // Transaksi, Rincian Biaya, Konfirmasi Pembayaran, Refund, Reschedule, Dokumentasi
        Route::get('/transaksi', [VendorTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/{transaction}', [VendorTransactionController::class, 'show'])->name('transactions.show');
        Route::post('/transaksi/{transaction}/quote', [VendorTransactionController::class, 'storeQuote'])->name('transactions.quote.store');
        Route::post('/payments/{payment}/confirm', [VendorTransactionController::class, 'confirmPayment'])->name('payments.confirm');
        Route::post('/transaksi/{transaction}/cancel', [TransactionSideController::class, 'cancelAfterDp'])->name('transactions.cancel');
        Route::post('/refunds/{refund}/proof', [TransactionSideController::class, 'uploadRefundProof'])->name('refunds.proof');
        Route::post('/reschedules/{reschedule}/respond', [TransactionSideController::class, 'respondReschedule'])->name('reschedules.respond');
        Route::post('/transaksi/{transaction}/documentation', [VendorTransactionController::class, 'uploadDocumentation'])->name('transactions.documentation.store');
        Route::post('/transaksi/{transaction}/event-done', [VendorTransactionController::class, 'markEventDone'])->name('transactions.event-done');

        // Jadwal Pesanan & Review
        Route::get('/jadwal', [VendorTransactionController::class, 'schedules'])->name('schedules.index');
        Route::get('/review', [VendorTransactionController::class, 'reviews'])->name('reviews.index');
        Route::post('/review/{review}/reply', [VendorTransactionController::class, 'replyReview'])->name('reviews.reply');
    });
});

// ==========================================
// RUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'pending_vendors' => VendorProfile::where('verification_status', VendorVerificationStatus::PENDING->value)->count(),
            'approved_vendors' => VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)->count(),
            'total_packages' => Package::count(),
            'active_transactions' => Transaction::whereNotIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ])->count(),
            'total_transactions' => Transaction::count(),
            'total_users' => User::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');

    Route::get('/verification', [AdminVerificationController::class, 'index'])->name('verification.index');
    Route::get('/verification/{vendor}', [AdminVerificationController::class, 'show'])->name('verification.show');
    Route::post('/verification/{vendor}/approve', [AdminVerificationController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{vendor}/reject', [AdminVerificationController::class, 'reject'])->name('verification.reject');
    Route::get('/verification/{vendor}/document/{type}', [AdminVerificationController::class, 'viewDocument'])->name('verification.document');

    Route::get('/verification-documents', [AdminVerificationDocumentController::class, 'index'])->name('documents.index');
    Route::post('/verification-documents', [AdminVerificationDocumentController::class, 'store'])->name('documents.store');
    Route::put('/verification-documents/{document}', [AdminVerificationDocumentController::class, 'update'])->name('documents.update');
    Route::delete('/verification-documents/{document}', [AdminVerificationDocumentController::class, 'destroy'])->name('documents.destroy');

    // Moderasi Paket (Peringatan, Takedown, Pulihkan)
    Route::get('/packages', [AdminPackageController::class, 'index'])->name('packages.index');
    Route::post('/packages/{package}/warn', [AdminPackageController::class, 'warn'])->name('packages.warn');
    Route::post('/packages/{package}/takedown', [AdminPackageController::class, 'takedown'])->name('packages.takedown');
    Route::post('/packages/{package}/restore', [AdminPackageController::class, 'restore'])->name('packages.restore');

    // Monitoring & Riwayat Transaksi
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/history', [AdminTransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');

    // P1: Manajemen Konten Inspirasi
    Route::get('/inspirations', [AdminInspirationController::class, 'index'])->name('inspirations.index');
    Route::post('/inspirations', [AdminInspirationController::class, 'store'])->name('inspirations.store');
    Route::put('/inspirations/{inspiration}', [AdminInspirationController::class, 'update'])->name('inspirations.update');
    Route::delete('/inspirations/{inspiration}', [AdminInspirationController::class, 'destroy'])->name('inspirations.destroy');

    // P2: Moderasi Review Dilaporkan
    Route::get('/review-reports', [AdminReviewReportController::class, 'index'])->name('reviews.reports');
    Route::post('/review-reports/{report}/resolve', [AdminReviewReportController::class, 'resolve'])->name('reviews.reports.resolve');

    // P3: Sengketa, Pengaturan Sistem, Audit Log, Monetisasi
    Route::get('/disputes', [AdminDisputeController::class, 'index'])->name('disputes.index');
    Route::get('/disputes/{dispute}', [AdminDisputeController::class, 'show'])->name('disputes.show');
    Route::post('/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('disputes.resolve');

    Route::get('/settings', [AdminSystemSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSystemSettingController::class, 'update'])->name('settings.update');

    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

    Route::get('/subscriptions', [SubscriptionController::class, 'adminIndex'])->name('subscriptions.index');
    Route::post('/subscriptions/{platformPayment}/verify', [SubscriptionController::class, 'verifyPayment'])->name('subscriptions.verify');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::get('/maintenance', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance', [AdminMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::post('/maintenance/stop', [AdminMaintenanceController::class, 'destroy'])->name('maintenance.stop');
});

// ==========================================
// LOGOUT
// ==========================================
Route::middleware(['maintenance', 'auth'])->post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/cari-paket', [\App\Http\Controllers\PackageSearchController::class, 'index'])
    ->name('packages.search');