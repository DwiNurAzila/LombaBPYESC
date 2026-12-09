<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Package Categories
        Schema::create('package_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Extend packages table
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'package_category_id')) {
                $table->foreignId('package_category_id')->nullable()->after('vendor_id')->constrained('package_categories')->nullOnDelete();
            }
            if (!Schema::hasColumn('packages', 'venue_type')) {
                $table->string('venue_type', 20)->default('indoor')->after('location'); // indoor, outdoor, hybrid
            }
            if (!Schema::hasColumn('packages', 'status')) {
                $table->string('status', 20)->default('active')->after('has_documentation'); // draft, active, takedown
            }
        });

        // 3. Package Images, Cost Breakdowns, Facilities, Timelines
        Schema::create('package_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_cost_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('estimated_price')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('name');
            $table->string('detail')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_timelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('phase_title');
            $table->text('activity');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Consultations & Messages
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->date('event_date');
            $table->text('initial_message');
            $table->string('status', 30)->default('pending'); // pending, accepted, rejected, completed, expired, cancelled
            $table->string('media_type', 20)->nullable(); // chat, meeting
            $table->date('meeting_date')->nullable();
            $table->string('meeting_time', 20)->nullable();
            $table->string('meeting_location')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // 5. Transactions, Quotes, Quote Items, Payment Schedules, Payments
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();
            $table->foreignId('consultation_id')->nullable()->constrained('consultations')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->date('event_date');
            $table->string('status', 40)->default('pending_quote');
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->unsignedInteger('version')->default(1);
            $table->string('status', 30)->default('submitted'); // submitted, revision_requested, approved, superseded
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->unsignedTinyInteger('dp_percentage')->default(30);
            $table->date('dp_due_date')->nullable();
            $table->date('final_due_date')->nullable();
            $table->text('notes')->nullable();
            $table->text('customer_feedback')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_quote_id')->constrained('transaction_quotes')->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->text('customer_comment')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('transaction_quote_id')->nullable()->constrained('transaction_quotes')->nullOnDelete();
            $table->string('term_name');
            $table->string('term_type', 20)->default('dp'); // dp, final, custom
            $table->unsignedBigInteger('amount')->default(0);
            $table->date('due_date')->nullable();
            $table->string('status', 30)->default('unpaid'); // unpaid, waiting_confirmation, paid, rejected
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('payment_schedule_id')->constrained('payment_schedules')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('amount')->default(0);
            $table->string('payment_method', 50)->nullable();
            $table->string('sender_bank_name', 100)->nullable();
            $table->string('sender_account_name', 150)->nullable();
            $table->string('proof_path');
            $table->string('status', 30)->default('pending'); // pending, accepted, rejected
            $table->text('rejection_reason')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        // 6. Order Schedules, Documentations, Reviews, Vendor Availability
        Schema::create('order_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->date('event_date');
            $table->string('status', 30)->default('scheduled'); // scheduled, event_done, completed, cancelled
            $table->timestamp('event_done_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->timestamp('taken_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->text('vendor_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_profile_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->date('date');
            $table->string('status', 20)->default('booked'); // booked, blocked
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->unique(['vendor_profile_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_availability');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('documentations');
        Schema::dropIfExists('order_schedules');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_schedules');
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('transaction_quotes');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('package_timelines');
        Schema::dropIfExists('package_facilities');
        Schema::dropIfExists('package_cost_breakdowns');
        Schema::dropIfExists('package_images');

        Schema::table('packages', function (Blueprint $table) {
            if (Schema::hasColumn('packages', 'package_category_id')) {
                $table->dropConstrainedForeignId('package_category_id');
            }
            $table->dropColumn(['venue_type', 'status']);
        });

        Schema::dropIfExists('package_categories');
    }
};
