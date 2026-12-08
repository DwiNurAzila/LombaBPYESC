<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update users table: flexible role string ('pelanggan', 'vendor', 'admin') & status ('active', 'suspended')
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('pelanggan')->change();
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status', 20)->default('active')->after('role');
            }
        });

        // Normalize legacy 'pengantin' role values if any exist
        DB::table('users')->where('role', 'pengantin')->update(['role' => 'pelanggan']);

        // 2. Rename vendors -> vendor_profiles and align columns
        if (Schema::hasTable('vendors') && !Schema::hasTable('vendor_profiles')) {
            Schema::rename('vendors', 'vendor_profiles');
        }

        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->text('address')->nullable()->change();
            $table->string('verification_status', 30)->default('unverified')->change();

            if (!Schema::hasColumn('vendor_profiles', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('social_media');
            }
            if (!Schema::hasColumn('vendor_profiles', 'bank_account_number')) {
                $table->string('bank_account_number')->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('vendor_profiles', 'bank_account_holder')) {
                $table->string('bank_account_holder')->nullable()->after('bank_account_number');
            }
        });

        // 3. Create verification_documents (admin-configurable required documents)
        if (!Schema::hasTable('verification_documents')) {
            Schema::create('verification_documents', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->boolean('is_required')->default(true);
                $table->boolean('is_active')->default(true);
                $table->string('allowed_mimes')->default('pdf,jpg,jpeg,png');
                $table->unsignedInteger('max_size_kb')->default(5120);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 4. Create vendor_verifications (verification submissions & review history)
        if (!Schema::hasTable('vendor_verifications')) {
            Schema::create('vendor_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
                $table->string('status', 30)->default('pending');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }

        // 5. Create vendor_verification_details (uploaded files per document)
        if (!Schema::hasTable('vendor_verification_details')) {
            Schema::create('vendor_verification_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vendor_verification_id')->constrained('vendor_verifications')->cascadeOnDelete();
                $table->foreignId('verification_document_id')->constrained('verification_documents')->cascadeOnDelete();
                $table->string('file_path');
                $table->string('original_name')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->timestamps();
            });
        }

        // 6. Add admin takedown columns on packages
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'is_taken_down')) {
                $table->boolean('is_taken_down')->default(false)->after('has_documentation');
            }
            if (!Schema::hasColumn('packages', 'takedown_reason')) {
                $table->text('takedown_reason')->nullable()->after('is_taken_down');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['is_taken_down', 'takedown_reason']);
        });

        Schema::dropIfExists('vendor_verification_details');
        Schema::dropIfExists('vendor_verifications');
        Schema::dropIfExists('verification_documents');

        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'bank_account_number', 'bank_account_holder']);
        });

        if (Schema::hasTable('vendor_profiles') && !Schema::hasTable('vendors')) {
            Schema::rename('vendor_profiles', 'vendors');
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
