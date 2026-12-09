<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_profiles', 'cover_url')) {
                $table->string('cover_url')->nullable()->after('logo_path');
            }
        });

        Schema::table('package_images', function (Blueprint $table) {
            if (!Schema::hasColumn('package_images', 'thumbnail_url')) {
                $table->string('thumbnail_url')->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('package_images', 'caption')) {
                $table->string('caption')->nullable()->after('thumbnail_url');
            }
        });

        Schema::create('vendor_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('event_date')->nullable();
            $table->string('venue_type', 20)->default('indoor'); // indoor, outdoor, both
            $table->string('city')->nullable();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->string('status', 20)->default('visible'); // visible, hidden
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vendor_portfolio_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('vendor_portfolios')->cascadeOnDelete();
            $table->string('image_url');
            $table->string('thumbnail_url')->nullable();
            $table->string('caption')->nullable();
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('order_index')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_portfolio_images');
        Schema::dropIfExists('vendor_portfolios');

        Schema::table('package_images', function (Blueprint $table) {
            if (Schema::hasColumn('package_images', 'caption')) {
                $table->dropColumn('caption');
            }
            if (Schema::hasColumn('package_images', 'thumbnail_url')) {
                $table->dropColumn('thumbnail_url');
            }
        });

        Schema::table('vendor_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('vendor_profiles', 'cover_url')) {
                $table->dropColumn('cover_url');
            }
        });
    }
};
