<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            if (!Schema::hasColumn('inspirations', 'origin_label')) {
                $table->string('origin_label', 120)->nullable()->after('category_label');
            }
            if (!Schema::hasColumn('inspirations', 'info_highlights')) {
                $table->json('info_highlights')->nullable()->after('estimated_budget');
            }
            if (!Schema::hasColumn('inspirations', 'ritual_steps')) {
                $table->json('ritual_steps')->nullable()->after('info_highlights');
            }
            if (!Schema::hasColumn('inspirations', 'equipment_items')) {
                $table->json('equipment_items')->nullable()->after('ritual_steps');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspirations', function (Blueprint $table) {
            foreach (['equipment_items', 'ritual_steps', 'info_highlights', 'origin_label'] as $col) {
                if (Schema::hasColumn('inspirations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
