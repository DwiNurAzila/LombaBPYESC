<?php

use App\Enums\VendorVerificationStatus;
use App\Http\Controllers\AdminMaintenanceController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminVerificationController;
use App\Http\Controllers\AdminVerificationDocumentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\VendorOnboardingController;
use App\Http\Controllers\VendorPackageController;
use App\Http\Controllers\VendorWorkspaceController;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE HALAMAN DEPAN / DASHBOARD PUBLIK (TAMU & SEMUA ROLE)
// ==========================================
Route::middleware(['maintenance', 'active'])->get('/', function () {
    $featuredPackages = Package::where('is_taken_down', false)
        ->whereHas('vendor', fn ($q) => $q->where('verification_status', VendorVerificationStatus::APPROVED->value))
        ->with(['vendor', 'galleries'])
        ->latest()
        ->take(3)
        ->get();

    return view('pelanggan.home', compact('featuredPackages'));
})->name('home');

// ==========================================
// RUTE AUTENTIKASI (TAMU / GUEST)
// ==========================================
Route::middleware(['maintenance', 'redirect.auth', 'prevent-back'])->group(function () {
    // Login Terpadu (Semua role: Pelanggan, Vendor, Admin)
    Route::get('/login', [AuthController::class, 'showLoginPelanggan'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPelanggan']);

    // Registrasi Pelanggan
    Route::get('/register', [AuthController::class, 'showRegisterPelanggan'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPelanggan']);

    // Alias Login Vendor & Registrasi Vendor (dari halaman login)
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
// RUTE KHUSUS PELANGGAN
// ==========================================
Route::middleware(['maintenance', 'auth', 'active', 'role:pelanggan'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('pelanggan.dashboard');

    Route::get('/katalog', [PelangganController::class, 'katalog'])->name('pelanggan.katalog');
    Route::get('/kalkulator', [PelangganController::class, 'kalkulator'])->name('pelanggan.kalkulator');
    Route::get('/pembanding', [PelangganController::class, 'pembanding'])->name('pelanggan.pembanding');
    Route::get('/konsultasi', [PelangganController::class, 'konsultasi'])->name('pelanggan.konsultasi');
    Route::get('/pesanan', [PelangganController::class, 'pesanan'])->name('pelanggan.pesanan');
    Route::get('/pesanan/{booking}', [PelangganController::class, 'showPesanan'])->name('pelanggan.pesanan.show');
});

// ==========================================
// RUTE KHUSUS VENDOR
// ==========================================
Route::middleware(['maintenance', 'auth', 'active', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    // Dashboard Vendor
    Route::get('/dashboard', function () {
        $vendor = auth()->user()->vendorProfile;
        return view('vendor.dashboard', compact('vendor'));
    })->name('dashboard');

    // Validasi Perusahaan (bisa dibuka semua status vendor: unverified/pending/rejected/approved)
    Route::get('/onboarding', [VendorOnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding', [VendorOnboardingController::class, 'store'])->name('onboarding.store');
    Route::get('/onboarding/document/{detail}', [VendorOnboardingController::class, 'viewOwnDocument'])->name('onboarding.document');

    // Fitur Terkunci Sampai Vendor APPROVED
    Route::middleware('vendor.approved')->group(function () {
        Route::get('/packages', [VendorPackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/create', [VendorPackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [VendorPackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/{package}/edit', [VendorPackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{package}', [VendorPackageController::class, 'update'])->name('packages.update');
        Route::delete('/packages/{package}', [VendorPackageController::class, 'destroy'])->name('packages.destroy');

        Route::get('/konsultasi', [VendorWorkspaceController::class, 'konsultasi'])->name('konsultasi');
    });
});

// ==========================================
// RUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', function () {
        $stats = [
            'pending_vendors' => VendorProfile::where('verification_status', VendorVerificationStatus::PENDING->value)->count(),
            'approved_vendors' => VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)->count(),
            'total_packages' => Package::count(),
            'total_bookings' => Booking::count(),
            'total_users' => User::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');

    // Validasi Vendor
    Route::get('/verification', [AdminVerificationController::class, 'index'])->name('verification.index');
    Route::get('/verification/{vendor}', [AdminVerificationController::class, 'show'])->name('verification.show');
    Route::post('/verification/{vendor}/approve', [AdminVerificationController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{vendor}/reject', [AdminVerificationController::class, 'reject'])->name('verification.reject');
    Route::get('/verification/{vendor}/document/{type}', [AdminVerificationController::class, 'viewDocument'])->name('verification.document');

    // Pengaturan Dokumen Wajib (Dinamis tanpa ngoding)
    Route::get('/verification-documents', [AdminVerificationDocumentController::class, 'index'])->name('documents.index');
    Route::post('/verification-documents', [AdminVerificationDocumentController::class, 'store'])->name('documents.store');
    Route::put('/verification-documents/{document}', [AdminVerificationDocumentController::class, 'update'])->name('documents.update');
    Route::delete('/verification-documents/{document}', [AdminVerificationDocumentController::class, 'destroy'])->name('documents.destroy');

    // Takedown Paket (Admin hanya takedown, bukan CRUD)
    Route::get('/packages', [AdminPackageController::class, 'index'])->name('packages.index');
    Route::post('/packages/{package}/takedown', [AdminPackageController::class, 'takedown'])->name('packages.takedown');
    Route::post('/packages/{package}/restore', [AdminPackageController::class, 'restore'])->name('packages.restore');

    // Monitoring Transaksi
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');

    // Manajemen Status Pengguna (Active / Suspended)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Maintenance Mode
    Route::get('/maintenance', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance', [AdminMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::post('/maintenance/stop', [AdminMaintenanceController::class, 'destroy'])->name('maintenance.stop');
});

// ==========================================
// LOGOUT (UMUM UNTUK USER LOGIN)
// ==========================================
Route::middleware(['maintenance', 'auth'])->post('/logout', [AuthController::class, 'logout'])->name('logout');
