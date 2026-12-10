<?php

namespace Tests\Feature;

use App\Enums\VendorVerificationStatus;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\User;
use App\Models\VendorPortfolio;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function switchUser(User $user): self
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    private function makeApprovedVendor(string $email, string $brandName): array
    {
        $user = User::create([
            'name' => $brandName . ' Owner',
            'email' => $email,
            'whatsapp' => '0812' . rand(10000000, 99999999),
            'password' => 'password123',
            'role' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $profile = VendorProfile::create([
            'user_id' => $user->id,
            'brand_name' => $brandName,
            'address' => 'Surabaya',
            'description' => 'WO Profesional Surabaya',
            'business_whatsapp' => $user->whatsapp,
            'verification_status' => VendorVerificationStatus::APPROVED,
        ]);

        return [$user, $profile];
    }

    public function test_gal01_to_gal05_package_gallery_rules_and_limits(): void
    {
        Storage::fake('public');
        $this->seed();

        $vendorUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();

        // GAL-04: Reject active package without cover photo
        $this->switchUser($vendorUser)->post(route('vendor.packages.store'), [
            'name' => 'Paket Tanpa Cover',
            'description' => 'Harus ditolak jika active tanpa cover.',
            'base_price' => 15000000,
            'guest_capacity' => 100,
            'duration_hours' => 6,
            'location' => 'Yogyakarta',
            'venue_type' => 'indoor',
            'status' => 'active',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('packages', ['name' => 'Paket Tanpa Cover']);

        // Create as draft first, then test activating without cover
        $this->switchUser($vendorUser)->post(route('vendor.packages.store'), [
            'name' => 'Paket Draft Kosong',
            'description' => 'Draft tanpa foto.',
            'base_price' => 15000000,
            'guest_capacity' => 100,
            'duration_hours' => 6,
            'location' => 'Yogyakarta',
            'venue_type' => 'indoor',
            'status' => 'draft',
        ])->assertRedirect(route('vendor.packages.index'));

        $draftPackage = Package::where('name', 'Paket Draft Kosong')->firstOrFail();
        $this->switchUser($vendorUser)->put(route('vendor.packages.update', $draftPackage), [
            'name' => 'Paket Draft Kosong',
            'description' => 'Masih tanpa foto.',
            'base_price' => 15000000,
            'guest_capacity' => 100,
            'duration_hours' => 6,
            'location' => 'Yogyakarta',
            'venue_type' => 'indoor',
            'status' => 'active',
        ])->assertSessionHasErrors('status');

        // GAL-01: Upload cover + multiple gallery photos at once, verify thumbnails (~400px)
        $this->switchUser($vendorUser)->post(route('vendor.packages.store'), [
            'name' => 'Paket Galeri Lengkap',
            'description' => 'Paket dengan galeri lengkap.',
            'base_price' => 35000000,
            'guest_capacity' => 250,
            'duration_hours' => 8,
            'location' => 'Yogyakarta',
            'venue_type' => 'outdoor',
            'status' => 'active',
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 1000, 600),
            'cover_caption' => 'Pelaminan utama',
            'gallery_images' => [
                UploadedFile::fake()->image('g1.png', 900, 600),
                UploadedFile::fake()->image('g2.jpg', 900, 600),
                UploadedFile::fake()->image('g3.jpg', 900, 600),
            ],
            'gallery_captions' => ['Area tamu', 'Dekorasi taman', 'Pencahayaan'],
        ])->assertRedirect(route('vendor.packages.index'));

        $pkg = Package::where('name', 'Paket Galeri Lengkap')->with('images')->firstOrFail();
        $this->assertCount(4, $pkg->images);

        foreach ($pkg->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
            $this->assertNotNull($img->thumbnail_url);
            Storage::disk('public')->assertExists($img->thumbnail_url);
        }

        // GAL-02: Reorder and switch cover photo
        $secondImg = $pkg->images->where('is_cover', false)->values()->get(0);
        $this->switchUser($vendorUser)
            ->patch(route('vendor.packages.images.cover', [$pkg, $secondImg]))
            ->assertRedirect();

        $this->assertTrue($secondImg->fresh()->is_cover);
        $this->assertSame(1, $pkg->images()->where('is_cover', true)->count());

        $this->switchUser($vendorUser)
            ->patch(route('vendor.packages.images.reorder', $pkg), [
                'orders' => [$secondImg->id => 1],
                'captions' => [$secondImg->id => 'Caption baru'],
            ])
            ->assertRedirect();
        $this->assertSame('Caption baru', $secondImg->fresh()->caption);

        // GAL-03: Deleting cover photo auto-promotes first remaining ordered image
        $currentCover = $pkg->images()->where('is_cover', true)->firstOrFail();
        $expectedNext = $pkg->images()->where('id', '!=', $currentCover->id)->orderBy('sort_order')->orderBy('id')->firstOrFail();

        $this->switchUser($vendorUser)
            ->delete(route('vendor.packages.images.destroy', [$pkg, $currentCover]))
            ->assertRedirect();

        $this->assertTrue($expectedNext->fresh()->is_cover);

        // GAL-05: Reject uploading beyond 12 photos per package (currently 3, add 10 = 13)
        $tooMany = [];
        for ($i = 0; $i < 10; $i++) {
            $tooMany[] = UploadedFile::fake()->image("extra_{$i}.jpg", 600, 400);
        }

        $this->switchUser($vendorUser)->put(route('vendor.packages.update', $pkg), [
            'name' => $pkg->name,
            'description' => $pkg->description,
            'base_price' => $pkg->base_price,
            'guest_capacity' => $pkg->guest_capacity,
            'duration_hours' => $pkg->duration_hours,
            'location' => $pkg->location,
            'venue_type' => $pkg->venue_type,
            'status' => 'active',
            'gallery_images' => $tooMany,
        ])->assertSessionHasErrors('gallery_images');
    }

    public function test_gal06_rejects_php_spoofed_as_jpg_and_oversized_file(): void
    {
        Storage::fake('public');
        $this->seed();

        $vendorUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();
        $phpPayload = UploadedFile::fake()->createWithContent(
            'malicious.jpg',
            "<?php echo 'hacked'; ?>"
        );

        $this->switchUser($vendorUser)->post(route('vendor.packages.store'), [
            'name' => 'Paket Upload Palsu',
            'description' => 'Tes validasi MIME.',
            'base_price' => 20000000,
            'guest_capacity' => 100,
            'duration_hours' => 6,
            'location' => 'Yogyakarta',
            'venue_type' => 'indoor',
            'status' => 'active',
            'cover_image' => $phpPayload,
        ])->assertSessionHasErrors('cover_image');

        $oversized = UploadedFile::fake()->create('huge.jpg', 5500, 'image/jpeg');
        $this->switchUser($vendorUser)->post(route('vendor.packages.store'), [
            'name' => 'Paket Oversize',
            'description' => 'Tes batas 5MB.',
            'base_price' => 20000000,
            'guest_capacity' => 100,
            'duration_hours' => 6,
            'location' => 'Yogyakarta',
            'venue_type' => 'indoor',
            'status' => 'active',
            'cover_image' => $oversized,
        ])->assertSessionHasErrors('cover_image');
    }

    public function test_gal07_to_gal10_and_gal15_portfolio_crud_limits_authorization_and_package_safety(): void
    {
        Storage::fake('public');
        $this->seed();

        $vendorAUser = User::where('email', 'vendor.approved@sakura.test')->firstOrFail();
        $vendorA = $vendorAUser->freshVendorProfile();
        $vendorPendingUser = User::where('email', 'vendor.pending@sakura.test')->firstOrFail();
        [$vendorBUser, $vendorB] = $this->makeApprovedVendor('vendorb@sakura.test', 'Vendor B Studio');

        // GAL-10: Pending vendor cannot access portfolio feature (same lock rule as package CRUD)
        $this->switchUser($vendorPendingUser)
            ->get(route('vendor.portfolios.index'))
            ->assertRedirect(route('vendor.onboarding'));
        $this->switchUser($vendorPendingUser)
            ->postJson(route('vendor.portfolios.store'), ['title' => 'Blocked'])
            ->assertStatus(403);

        // Upload vendor logo & banner via existing profile page (branding route)
        $this->switchUser($vendorAUser)->post(route('vendor.onboarding.branding'), [
            'logo' => UploadedFile::fake()->image('logo.png', 500, 500),
            'banner' => UploadedFile::fake()->image('banner.jpg', 1200, 400),
            'description' => 'Deskripsi terbaru WO.',
        ])->assertRedirect(route('vendor.onboarding'));
        $this->assertNotNull($vendorA->fresh()->cover_url);

        // GAL-07: Vendor creates portfolio album with linked package & photos
        $linkedPackage = $vendorA->packages()->firstOrFail();
        $this->switchUser($vendorAUser)->post(route('vendor.portfolios.store'), [
            'title' => 'Pernikahan Modern Klasik - Semarang',
            'description' => 'Acara pernikahan 300 tamu.',
            'event_date' => '2026-10-10',
            'venue_type' => 'both',
            'city' => 'Semarang',
            'package_id' => $linkedPackage->id,
            'images' => [
                UploadedFile::fake()->image('p1.jpg', 800, 600),
                UploadedFile::fake()->image('p2.jpg', 800, 600),
            ],
        ])->assertRedirect();

        $album = VendorPortfolio::where('title', 'Pernikahan Modern Klasik - Semarang')->firstOrFail();
        $this->assertCount(2, $album->images);

        // GAL-08a: Reject > 20 photos in one album
        $tooManyAlbumImgs = [];
        for ($i = 0; $i < 19; $i++) {
            $tooManyAlbumImgs[] = UploadedFile::fake()->image("alb_{$i}.jpg", 500, 400);
        }
        $this->switchUser($vendorAUser)
            ->post(route('vendor.portfolios.images.store', $album), ['images' => $tooManyAlbumImgs])
            ->assertSessionHasErrors('images');

        // GAL-09: Vendor B cannot modify/delete Vendor A's portfolio or package image
        $this->switchUser($vendorBUser)
            ->get(route('vendor.portfolios.edit', $album))
            ->assertStatus(403);
        $this->switchUser($vendorBUser)
            ->delete(route('vendor.portfolios.destroy', $album))
            ->assertStatus(403);

        $vendorAPkgImage = PackageImage::where('package_id', $linkedPackage->id)->firstOrFail();
        $this->switchUser($vendorBUser)
            ->delete(route('vendor.packages.images.destroy', [$linkedPackage, $vendorAPkgImage]))
            ->assertStatus(403);

        // GAL-08b: Vendor B cannot create more than 10 albums
        for ($i = 1; $i <= 10; $i++) {
            VendorPortfolio::create([
                'vendor_id' => $vendorB->id,
                'title' => "Album B #{$i}",
                'venue_type' => 'indoor',
                'city' => 'Surabaya',
                'status' => 'visible',
            ]);
        }
        $this->switchUser($vendorBUser)->post(route('vendor.portfolios.store'), [
            'title' => 'Album B #11',
            'venue_type' => 'indoor',
            'city' => 'Surabaya',
        ])->assertSessionHasErrors('title');

        // GAL-15: Deleting album linked to package leaves the package intact
        $this->switchUser($vendorAUser)
            ->delete(route('vendor.portfolios.destroy', $album))
            ->assertRedirect(route('vendor.portfolios.index'));
        $this->assertSoftDeleted('vendor_portfolios', ['id' => $album->id]);
        $this->assertDatabaseHas('packages', ['id' => $linkedPackage->id]);
    }

    public function test_gal11_to_gal14_customer_catalog_vendor_profile_lightbox_and_empty_state(): void
    {
        Storage::fake('public');
        $this->seed();

        $pelanggan = User::where('email', 'pelanggan@sakura.test')->firstOrFail();
        $vendorApproved = VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)->firstOrFail();
        [$unusedVendorUser, $emptyApprovedVendor] = $this->makeApprovedVendor('empty@sakura.test', 'Empty Galeri WO');
        $pendingVendor = VendorProfile::where('verification_status', VendorVerificationStatus::PENDING->value)->firstOrFail();

        // Package draft hidden from catalog (GAL-11)
        Package::create([
            'vendor_id' => $vendorApproved->id,
            'name' => 'Paket Rahasia Draft',
            'description' => 'Draft',
            'base_price' => 10000000,
            'guest_capacity' => 50,
            'duration_hours' => 4,
            'location' => 'Solo',
            'venue_type' => 'indoor',
            'status' => 'draft',
        ]);

        // Katalog paket renders lazy-loaded thumbnails and hides draft/unapproved (GAL-11, GAL-13)
        $this->switchUser($pelanggan)
            ->get(route('pelanggan.katalog'))
            ->assertOk()
            ->assertSee('Paket Intimate Akad &amp; Syukuran', false)
            ->assertSee('loading="lazy"', false)
            ->assertDontSee('Paket Rahasia Draft');

        // Detail paket renders interactive gallery, thumbnails, and Lightbox markup (GAL-12)
        $package = $vendorApproved->packages()->where('status', 'active')->firstOrFail();
        $package->images()->create([
            'image_path' => 'packages/extra_test.png',
            'thumbnail_url' => 'packages/thumbs/extra_test.png',
            'caption' => 'Galeri kedua',
            'is_cover' => false,
            'sort_order' => 1,
        ]);
        $this->get(route('pelanggan.paket.show', $package))
            ->assertOk()
            ->assertSee('sakura-lightbox')
            ->assertSee('pkg-gallery-main')
            ->assertSee('pkg-gallery-prev')
            ->assertSee('pkg-gallery-next');

        // Katalog vendor shows approved vendors + supports city search, hides pending vendor (GAL-11)
        $this->get(route('pelanggan.vendors', ['city' => 'Yogyakarta']))
            ->assertOk()
            ->assertSee($vendorApproved->brand_name)
            ->assertDontSee($pendingVendor->brand_name);

        // Profil vendor approved shows banner, tabs Portofolio|Paket|Review, and album lightbox data (GAL-07, GAL-12)
        $this->get(route('pelanggan.vendors.show', $vendorApproved))
            ->assertOk()
            ->assertSee('vendor-panel-portofolio')
            ->assertSee('vendor-panel-paket')
            ->assertSee('vendor-panel-review')
            ->assertSee('Pernikahan Adat Jawa Klasik - Yogyakarta')
            ->assertSee('sakura-lightbox');

        // Vendor pending 404 on customer vendor profile
        $this->get(route('pelanggan.vendors.show', $pendingVendor))->assertNotFound();

        // GAL-14: Approved vendor without portfolio shows placeholder & "Belum ada portofolio"
        $this->get(route('pelanggan.vendors.show', $emptyApprovedVendor))
            ->assertOk()
            ->assertSee('Belum ada portofolio');
    }
}
