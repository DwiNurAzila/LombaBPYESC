<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            // Rating rata-rata (misal: 4.96)
            $table->decimal('rating', 3, 2)->default(0.00)->after('description');
            // Jumlah ulasan (misal: 64)
            $table->integer('review_count')->default(0)->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['rating', 'review_count']);
        });
    }
};