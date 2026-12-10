<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rentang kapasitas paket (untuk penyaringan & skor rekomendasi).
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'capacity_min')) {
                $table->unsignedInteger('capacity_min')->nullable()->after('guest_capacity');
            }
            if (!Schema::hasColumn('packages', 'capacity_max')) {
                $table->unsignedInteger('capacity_max')->nullable()->after('capacity_min');
            }
        });

        // Isi data lama: rentang wajar dari guest_capacity (60% - 100%).
        DB::table('packages')
            ->whereNull('capacity_min')
            ->orderBy('id')
            ->chunkById(100, function ($packages) {
                foreach ($packages as $package) {
                    $capacity = max(1, (int) $package->guest_capacity);
                    DB::table('packages')->where('id', $package->id)->update([
                        'capacity_min' => max(1, (int) floor($capacity * 0.6)),
                        'capacity_max' => $capacity,
                    ]);
                }
            });

        // 2. Kategori pos biaya pada rincian biaya acuan paket.
        Schema::table('package_cost_breakdowns', function (Blueprint $table) {
            if (!Schema::hasColumn('package_cost_breakdowns', 'pos_key')) {
                $table->enum('pos_key', ['venue', 'katering', 'dekorasi', 'dokumentasi', 'lainnya'])
                    ->nullable()
                    ->after('item_name');
            }
        });

        DB::table('package_cost_breakdowns')
            ->whereNull('pos_key')
            ->update(['pos_key' => 'lainnya']);

        // 3. Data tambahan pada riwayat perhitungan.
        Schema::table('calculator_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('calculator_logs', 'city')) {
                $table->string('city', 100)->nullable()->after('venue_type');
            }
            if (!Schema::hasColumn('calculator_logs', 'focus_json')) {
                $table->json('focus_json')->nullable()->after('guest_count');
            }
            if (!Schema::hasColumn('calculator_logs', 'input_hash')) {
                $table->string('input_hash', 64)->nullable()->after('focus_json');
            }
        });

        $indexes = collect(Schema::getIndexes('calculator_logs'))->pluck('name');

        Schema::table('calculator_logs', function (Blueprint $table) use ($indexes) {
            if (!$indexes->contains('calculator_logs_user_id_created_at_index')) {
                $table->index(['user_id', 'created_at']);
            }
            if (!$indexes->contains('calculator_logs_user_id_input_hash_index')) {
                $table->index(['user_id', 'input_hash']);
            }
        });
    }

    public function down(): void
    {
        $indexes = collect(Schema::getIndexes('calculator_logs'))->pluck('name');

        Schema::table('calculator_logs', function (Blueprint $table) use ($indexes) {
            if ($indexes->contains('calculator_logs_user_id_input_hash_index')) {
                $table->dropIndex(['user_id', 'input_hash']);
            }
            if ($indexes->contains('calculator_logs_user_id_created_at_index')) {
                $table->dropIndex(['user_id', 'created_at']);
            }
            foreach (['city', 'focus_json', 'input_hash'] as $column) {
                if (Schema::hasColumn('calculator_logs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('package_cost_breakdowns', function (Blueprint $table) {
            if (Schema::hasColumn('package_cost_breakdowns', 'pos_key')) {
                $table->dropColumn('pos_key');
            }
        });

        Schema::table('packages', function (Blueprint $table) {
            foreach (['capacity_min', 'capacity_max'] as $column) {
                if (Schema::hasColumn('packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
