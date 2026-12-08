<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->text('reason'); // Alasan maintenance
            $table->enum('target', ['user', 'vendor', 'all']); // Target role
            $table->boolean('is_active')->default(true); // Status aktif
            $table->dateTime('estimated_end')->nullable(); // Estimasi selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};