<?php

namespace Tests\Feature;

use App\Enums\VendorVerificationStatus;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_the_about_page_with_live_catalog_data(): void
    {
        $this->seed();

        $response = $this->get(route('pelanggan.tentang'));

        $response->assertOk();
        $response->assertSee('Tentang Sakura');
        $response->assertSee('Pilar Solusi Sakura');
        $response->assertSee('Vendor terverifikasi');
        $response->assertSee('Rentang anggaran terpublikasi');

        foreach (PackageCategory::all() as $category) {
            $response->assertSee($category->name);
        }
    }

    public function test_about_page_counts_only_catalog_visible_packages(): void
    {
        $user = User::create([
            'name' => 'Vendor Draft Owner',
            'email' => 'vendor.draft@sakura.test',
            'whatsapp' => '081200000001',
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $profile = VendorProfile::create([
            'user_id' => $user->id,
            'brand_name' => 'Vendor Belum Terverifikasi',
            'address' => 'Jember',
            'description' => 'Profil menunggu verifikasi.',
            'business_whatsapp' => $user->whatsapp,
            'verification_status' => VendorVerificationStatus::PENDING,
        ]);

        $category = PackageCategory::create([
            'name' => 'Kategori Uji',
            'slug' => 'kategori-uji',
            'description' => 'Kategori untuk pengujian.',
        ]);

        Package::create([
            'vendor_id' => $profile->id,
            'package_category_id' => $category->id,
            'name' => 'Paket Tersembunyi',
            'description' => 'Tidak boleh muncul di katalog publik.',
            'base_price' => 99000000,
            'guest_capacity' => 200,
            'duration_hours' => 8,
            'location' => 'Jember',
            'status' => 'active',
            'is_taken_down' => false,
        ]);

        $response = $this->get(route('pelanggan.tentang'));

        $response->assertOk();
        $response->assertDontSee('Paket Tersembunyi');
        $response->assertViewHas('stats', fn ($stats) => $stats['catalog_packages'] === 0 && $stats['verified_vendors'] === 0);
        $response->assertViewHas('categories', fn ($categories) => $categories->firstWhere('name', 'Kategori Uji')->packages_count === 0);
    }
}
