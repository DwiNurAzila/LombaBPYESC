<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            if (!Schema::hasColumn('inspirations', 'category_label')) {
                $table->string('category_label', 120)->nullable()->after('theme');
            }
            if (!Schema::hasColumn('inspirations', 'palette_name')) {
                $table->string('palette_name', 120)->nullable()->after('category_label');
            }
            if (!Schema::hasColumn('inspirations', 'color_palette')) {
                $table->json('color_palette')->nullable()->after('palette_name');
            }
            if (!Schema::hasColumn('inspirations', 'curator_name')) {
                $table->string('curator_name', 120)->nullable()->after('color_palette');
            }
            if (!Schema::hasColumn('inspirations', 'estimated_budget')) {
                $table->string('estimated_budget', 120)->nullable()->after('curator_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            foreach (['estimated_budget', 'curator_name', 'color_palette', 'palette_name', 'category_label'] as $col) {
                if (Schema::hasColumn('inspirations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
