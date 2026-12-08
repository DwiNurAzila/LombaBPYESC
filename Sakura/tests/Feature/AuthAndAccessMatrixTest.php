<?php

namespace Tests\Feature;

use App\Enums\VendorVerificationStatus;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\VerificationDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndAccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_dashboard_but_protected_features_redirect_to_login(): void
    {
        $this->get('/')->assertOk();

        $this->get('/katalog')->assertRedirect(route('login'));
        $this->get('/kalkulator')->assertRedirect(route('login'));
        $this->get('/pembanding')->assertRedirect(route('login'));
        $this->get('/konsultasi')->assertRedirect(route('login'));
        $this->get('/pesanan')->assertRedirect(route('login'));
        $this->get('/vendor/dashboard')->assertRedirect(route('login'));
        $this->get('/vendor/packages')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/verification')->assertRedirect(route('login'));
    }

    public function test_pelanggan_can_register_with_min_8_char_password_and_login(): void
    {
        $response = $this->post('/register', [
            'names' => 'Siti & Budi',
            'email' => 'siti@sakura.test',
            'whatsapp' => '081234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'siti@sakura.test')->firstOrFail();
        $this->assertSame('pelanggan', $user->role);
        $this->assertSame('active', $user->status);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $loginResponse = $this->post('/login', [
            'email' => 'siti@sakura.test',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_vendor_registers_as_unverified_and_cannot_open_package_crud(): void
    {
        $response = $this->post('/register-vendor', [
            'name' => 'Dewi Lestari',
            'company_name' => 'Lestari Wedding Atelier',
            'email' => 'dewi@sakura.test',
            'whatsapp' => '081298765432',
            'password' => 'vendor123',
            'password_confirmation' => 'vendor123',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'dewi@sakura.test')->firstOrFail();
        $this->assertSame('vendor', $user->role);
        $this->assertNotNull($user->vendorProfile);
        $this->assertSame(VendorVerificationStatus::UNVERIFIED, $user->vendorProfile->verification_status);
        $this->assertSame('Lestari Wedding Atelier', $user->vendorProfile->brand_name);

        // Login via same /login page
        $this->post('/login', [
            'email' => 'dewi@sakura.test',
            'password' => 'vendor123',
        ])->assertRedirect(route('vendor.dashboard'));

        // Vendor unverified cannot access package CRUD or create package
        $this->get('/vendor/packages')->assertRedirect(route('vendor.onboarding'));
        $this->get('/vendor/packages/create')->assertRedirect(route('vendor.onboarding'));
        $this->post('/vendor/packages', ['name' => 'Test'])->assertRedirect(route('vendor.onboarding'));
    }

    public function test_login_does_not_leak_unregistered_email_and_blocks_suspended_user(): void
    {
        $unknown = $this->post('/login', [
            'email' => 'tidakada@sakura.test',
            'password' => 'wrongpass',
        ]);
        $unknown->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $suspended = User::create([
            'name' => 'Suspended User',
            'email' => 'suspended@sakura.test',
            'password' => 'password123',
            'role' => 'pelanggan',
            'status' => 'suspended',
            'email_verified_at' => now(),
        ]);

        $wrongPass = $this->post('/login', [
            'email' => $suspended->email,
            'password' => 'wrongpass',
        ]);
        $wrongPass->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $suspendedLogin = $this->post('/login', [
            'email' => $suspended->email,
            'password' => 'password123',
        ]);
        $suspendedLogin->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    private function switchUser(User $user): static
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    public function test_vendor_upload_validation_and_admin_approve_reject_workflow(): void
    {
        Storage::fake('local');

        $docNib = VerificationDocument::create([
            'name' => 'NIB',
            'slug' => 'nib',
            'is_required' => true,
            'is_active' => true,
            'allowed_mimes' => 'pdf,jpg,jpeg,png',
            'max_size_kb' => 5120,
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sakura.test',
            'password' => 'password123',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $vendorUser = User::create([
            'name' => 'Vendor One',
            'email' => 'vendor1@sakura.test',
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $vendor = VendorProfile::create([
            'user_id' => $vendorUser->id,
            'brand_name' => 'Vendor One WO',
            'verification_status' => VendorVerificationStatus::UNVERIFIED,
        ]);

        // Reject invalid file extension (.exe / .txt)
        $this->actingAs($vendorUser)->post('/vendor/onboarding', [
            'brand_name' => 'Vendor One WO',
            'business_whatsapp' => '0812345',
            'address' => 'Jl. Melati 1',
            'bank_name' => 'BCA',
            'bank_account_number' => '123456',
            'bank_account_holder' => 'Vendor One',
            'documents' => [
                $docNib->id => UploadedFile::fake()->create('malware.txt', 100, 'text/plain'),
            ],
        ])->assertSessionHasErrors("documents.{$docNib->id}");

        // Upload valid PDF
        $this->actingAs($vendorUser)->post('/vendor/onboarding', [
            'brand_name' => 'Vendor One WO',
            'business_whatsapp' => '0812345',
            'address' => 'Jl. Melati 1',
            'bank_name' => 'BCA',
            'bank_account_number' => '123456',
            'bank_account_holder' => 'Vendor One',
            'documents' => [
                $docNib->id => UploadedFile::fake()->create('nib_asli.pdf', 500, 'application/pdf'),
            ],
        ])->assertRedirect(route('vendor.onboarding'));

        $vendor->refresh();
        $this->assertSame(VendorVerificationStatus::PENDING, $vendor->verification_status);

        $detail = $vendor->latestVerification->details()->firstOrFail();
        $this->assertStringNotContainsString('nib_asli', $detail->file_path);
        Storage::disk('local')->assertExists($detail->file_path);

        // Admin rejects with reason
        $this->switchUser($admin)->post(route('admin.verification.reject', $vendor), [
            'rejection_reason' => 'NIB buram, unggah ulang.',
        ])->assertRedirect();

        $vendor->refresh();
        $this->assertSame(VendorVerificationStatus::REJECTED, $vendor->verification_status);
        $this->assertSame('NIB buram, unggah ulang.', $vendor->rejection_reason);

        // Vendor resubmits
        $this->switchUser($vendorUser)->post('/vendor/onboarding', [
            'brand_name' => 'Vendor One WO',
            'business_whatsapp' => '0812345',
            'address' => 'Jl. Melati 1',
            'bank_name' => 'BCA',
            'bank_account_number' => '123456',
            'bank_account_holder' => 'Vendor One',
            'documents' => [
                $docNib->id => UploadedFile::fake()->create('nib_jelas.pdf', 500, 'application/pdf'),
            ],
        ])->assertRedirect(route('vendor.onboarding'));

        $this->assertSame(VendorVerificationStatus::PENDING, $vendor->fresh()->verification_status);

        // Admin approves
        $this->switchUser($admin)->post(route('admin.verification.approve', $vendor))->assertRedirect();
        $this->assertSame(VendorVerificationStatus::APPROVED, $vendor->fresh()->verification_status);

        // Approved vendor can now open package CRUD and view status on onboarding
        $this->switchUser($vendorUser)->get('/vendor/onboarding')->assertOk();
        $this->switchUser($vendorUser)->get('/vendor/packages')->assertOk();
    }

    public function test_role_isolation_and_data_ownership_guards(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sakura.test',
            'password' => 'password123',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $pelangganA = User::create([
            'name' => 'Pelanggan A',
            'email' => 'a@sakura.test',
            'password' => 'password123',
            'role' => 'pelanggan',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $pelangganB = User::create([
            'name' => 'Pelanggan B',
            'email' => 'b@sakura.test',
            'password' => 'password123',
            'role' => 'pelanggan',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $vendorUserA = User::create([
            'name' => 'Vendor A',
            'email' => 'va@sakura.test',
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $vendorA = VendorProfile::create([
            'user_id' => $vendorUserA->id,
            'brand_name' => 'Vendor A WO',
            'verification_status' => VendorVerificationStatus::APPROVED,
        ]);

        $vendorUserB = User::create([
            'name' => 'Vendor B',
            'email' => 'vb@sakura.test',
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $vendorB = VendorProfile::create([
            'user_id' => $vendorUserB->id,
            'brand_name' => 'Vendor B WO',
            'verification_status' => VendorVerificationStatus::APPROVED,
        ]);

        $packageA = Package::create([
            'vendor_id' => $vendorA->id,
            'name' => 'Paket A',
            'description' => 'Desc',
            'base_price' => 10000000,
            'guest_capacity' => 100,
            'duration_hours' => 5,
            'location' => 'Jakarta',
        ]);

        $bookingB = Booking::create([
            'user_id' => $pelangganB->id,
            'package_id' => $packageA->id,
            'booking_date' => '2026-12-20',
            'status' => 'pending',
            'total_price' => 10000000,
        ]);

        // Cross-role access must be 403
        $this->switchUser($pelangganA)->get('/vendor/dashboard')->assertForbidden();
        $this->switchUser($pelangganA)->get('/admin/verification')->assertForbidden();

        $this->switchUser($vendorUserA)->get('/katalog')->assertForbidden();
        $this->switchUser($vendorUserA)->get('/admin/verification')->assertForbidden();

        $this->switchUser($admin)->get('/katalog')->assertForbidden();
        $this->switchUser($admin)->get('/vendor/dashboard')->assertForbidden();

        // Ownership checks: Pelanggan A cannot view Pelanggan B's booking
        $this->switchUser($pelangganA)->get("/pesanan/{$bookingB->id}")->assertForbidden();
        $this->switchUser($pelangganB)->get("/pesanan/{$bookingB->id}")->assertOk();

        // Vendor B cannot edit/delete Vendor A's package
        $this->switchUser($vendorUserB)->get("/vendor/packages/{$packageA->id}/edit")->assertForbidden();
        $this->switchUser($vendorUserB)->delete("/vendor/packages/{$packageA->id}")->assertForbidden();

        // Admin login via same /login route
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'admin@sakura.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeder_creates_all_demo_accounts(): void
    {
        Storage::fake('local');

        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@sakura.test', 'role' => 'admin', 'status' => 'active']);
        $this->assertDatabaseHas('users', ['email' => 'vendor.approved@sakura.test', 'role' => 'vendor', 'status' => 'active']);
        $this->assertDatabaseHas('users', ['email' => 'vendor.pending@sakura.test', 'role' => 'vendor', 'status' => 'active']);
        $this->assertDatabaseHas('users', ['email' => 'pelanggan@sakura.test', 'role' => 'pelanggan', 'status' => 'active']);

        $approvedVendor = User::where('email', 'vendor.approved@sakura.test')->firstOrFail()->vendorProfile;
        $this->assertSame(VendorVerificationStatus::APPROVED, $approvedVendor->verification_status);
        $this->assertGreaterThanOrEqual(2, $approvedVendor->packages()->count());

        $pendingVendor = User::where('email', 'vendor.pending@sakura.test')->firstOrFail()->vendorProfile;
        $this->assertSame(VendorVerificationStatus::PENDING, $pendingVendor->verification_status);
        $this->assertGreaterThan(0, $pendingVendor->latestVerification->details()->count());

        $this->get('/')->assertOk()->assertSee('Paket Intimate Akad');
    }

    public function test_admin_can_add_required_document_without_code_and_takedown_package(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin2@sakura.test',
            'password' => 'password123',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Admin adds new required document dynamically
        $this->switchUser($admin)->post(route('admin.documents.store'), [
            'name' => 'Akta Pendirian',
            'description' => 'Salinan akta perusahaan',
            'is_required' => '1',
            'is_active' => '1',
            'max_size_kb' => 3072,
        ])->assertRedirect();

        $doc = VerificationDocument::where('name', 'Akta Pendirian')->firstOrFail();

        $vendorUser = User::create([
            'name' => 'Vendor Dynamic',
            'email' => 'vdyn@sakura.test',
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $vendor = VendorProfile::create([
            'user_id' => $vendorUser->id,
            'brand_name' => 'Dynamic WO',
            'verification_status' => VendorVerificationStatus::UNVERIFIED,
        ]);

        // Vendor sees the new document on onboarding and cannot submit without it
        $this->switchUser($vendorUser)->get('/vendor/onboarding')->assertOk()->assertSee('Akta Pendirian');
        $this->switchUser($vendorUser)->post('/vendor/onboarding', [
            'brand_name' => 'Dynamic WO',
            'business_whatsapp' => '08123',
            'address' => 'Jl. Mawar',
            'bank_name' => 'BCA',
            'bank_account_number' => '111222',
            'bank_account_holder' => 'Dynamic WO',
        ])->assertSessionHasErrors("documents.{$doc->id}");

        // Admin takedown package
        $package = Package::create([
            'vendor_id' => $vendor->id,
            'name' => 'Paket Bermasalah',
            'description' => 'Desc',
            'base_price' => 5000000,
            'guest_capacity' => 50,
            'duration_hours' => 4,
            'location' => 'Solo',
        ]);

        $this->switchUser($admin)->post(route('admin.packages.takedown', $package), [
            'takedown_reason' => 'Melanggar ketentuan harga',
        ])->assertRedirect();

        $this->assertTrue($package->fresh()->is_taken_down);
    }

    public function test_logout_ends_session(): void
    {
        $user = User::create([
            'name' => 'Pelanggan',
            'email' => 'logout@sakura.test',
            'password' => 'password123',
            'role' => 'pelanggan',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->post('/login', [
            'email' => 'logout@sakura.test',
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/pesanan')->assertRedirect(route('login'));
    }
}
