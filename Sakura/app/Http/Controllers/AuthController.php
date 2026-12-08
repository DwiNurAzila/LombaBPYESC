<?php

namespace App\Http\Controllers;

use App\Enums\VendorVerificationStatus;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ==========================================
    // LOGIN TERPADU (PELANGGAN, VENDOR, ADMIN)
    // ==========================================

    public function showLoginPelanggan()
    {
        return view('Auth.login');
    }

    public function loginPelanggan(Request $request)
    {
        return $this->attemptUnifiedLogin($request);
    }

    public function showLoginVendor()
    {
        return view('Auth.login-vendor');
    }

    public function loginVendor(Request $request)
    {
        return $this->attemptUnifiedLogin($request);
    }

    protected function attemptUnifiedLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $this->ensureNotThrottled($request);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->isSuspended()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'email' => 'Akun Anda sedang dinonaktifkan (suspended). Silakan hubungi admin.',
                ]);
            }

            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->isVendor()) {
                return redirect()->intended(route('vendor.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        RateLimiter::hit($this->throttleKey($request), 60);
        throw ValidationException::withMessages([
            'email' => 'Email atau password salah.',
        ]);
    }

    // ==========================================
    // REGISTRASI PELANGGAN
    // ==========================================

    public function showRegisterPelanggan()
    {
        return view('Auth.register');
    }

    public function registerPelanggan(Request $request)
    {
        $nameInput = $request->filled('name') ? 'name' : 'names';

        $validated = $request->validate([
            $nameInput => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => 'required|string|max:20',
            'event_date' => 'nullable|string|max:50',
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);

        $fullName = $validated[$nameInput];

        User::create([
            'name' => $fullName,
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'couple_name' => $fullName,
            'event_date' => $validated['event_date'] ?? null,
            'password' => $validated['password'],
            'role' => 'pelanggan',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        return redirect()->route('login')->with('status', 'Registrasi pelanggan berhasil! Silakan masuk dengan email dan password Anda.');
    }

    // ==========================================
    // REGISTRASI VENDOR
    // ==========================================

    public function showRegisterVendor()
    {
        return view('Auth.register-vendor');
    }

    public function registerVendor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => 'required|string|max:20',
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'position' => $validated['position'] ?? 'Owner',
                'email' => $validated['email'],
                'whatsapp' => $validated['whatsapp'],
                'password' => $validated['password'],
                'role' => 'vendor',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            VendorProfile::create([
                'user_id' => $user->id,
                'brand_name' => $validated['company_name'],
                'business_whatsapp' => $validated['whatsapp'],
                'verification_status' => VendorVerificationStatus::UNVERIFIED,
            ]);
        });

        return redirect()->route('login')->with('status', 'Registrasi mitra vendor berhasil! Silakan masuk dan lengkapi Validasi Perusahaan.');
    }

    // ==========================================
    // RESET PASSWORD
    // ==========================================

    public function showForgotPassword()
    {
        return view('Auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));
        return back()->with('status', 'Jika email terdaftar, kami kirim tautan reset.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('Auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);

        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => null])->save();
            DB::table('sessions')->where('user_id', $user->getKey())->delete();
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil diubah.');
        }

        return back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email', 'guest')) . '|' . $request->ip());
    }

    private function ensureNotThrottled(Request $request): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }
    }
}
