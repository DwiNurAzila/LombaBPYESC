<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. P1: Calculator Logs
        Schema::create('calculator_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('budget');
            $table->string('venue_type', 20);
            $table->unsignedInteger('guest_count');
            $table->json('result_json');
            $table->timestamps();
        });

        // 2. P1: Inspirations & Inspiration Images
        Schema::create('inspirations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('theme', 100);
            $table->text('content');
            $table->string('status', 20)->default('published'); // draft, pending, published
            $table->timestamps();
        });

        Schema::create('inspiration_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspiration_id')->constrained('inspirations')->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. P1: In-app Notifications
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 60);
            $table->string('title');
            $table->text('message');
            $table->string('link')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // 4. P2: Extend vendor_availability with expires_at for 'held' status
        Schema::table('vendor_availability', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_availability', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('notes');
            }
        });

        // 5. P2: Quote Cancellation Rules, Cancellations, Refunds, Reschedule Requests
        Schema::create('quote_cancellation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_quote_id')->constrained('transaction_quotes')->cascadeOnDelete();
            $table->unsignedInteger('days_before_event');
            $table->unsignedTinyInteger('customer_refund_percentage'); // e.g. 50% or 0%
            $table->string('description');
            $table->timestamps();
        });

        Schema::create('cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->string('cancelled_by_role', 20); // pelanggan, vendor
            $table->text('reason');
            $table->unsignedBigInteger('refund_amount')->default(0);
            $table->string('status', 30)->default('approved'); // approved, refund_pending, completed
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cancellation_id')->constrained('cancellations')->cascadeOnDelete();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('proof_path')->nullable();
            $table->string('status', 30)->default('pending_transfer'); // pending_transfer, proof_uploaded, confirmed
            $table->timestamp('transferred_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reschedule_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->date('old_event_date');
            $table->date('new_event_date');
            $table->text('reason');
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->text('vendor_note')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        // 6. P2: Invoices & Contracts
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('payment_schedule_id')->constrained('payment_schedules')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('unpaid'); // unpaid, paid, cancelled
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->foreignId('transaction_id')->unique()->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('transaction_quote_id')->constrained('transaction_quotes')->cascadeOnDelete();
            $table->longText('terms_snapshot');
            $table->string('customer_signed_name');
            $table->timestamp('customer_signed_at');
            $table->string('vendor_signed_name');
            $table->timestamp('vendor_signed_at');
            $table->timestamps();
        });

        // 7. P2: Package Takedowns / Moderation History
        Schema::create('package_takedowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_type', 20); // warning, appeal, takedown, restore
            $table->text('reason');
            $table->text('vendor_appeal')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        // 8. P2: Review Reports & Extend reviews/documentations/quotes/order_schedules
        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('replied_at');
            }
        });

        Schema::table('documentations', function (Blueprint $table) {
            if (!Schema::hasColumn('documentations', 'uploaded_by')) {
                $table->foreignId('uploaded_by')->nullable()->after('vendor_profile_id')->constrained('users')->nullOnDelete();
            }
        });

        Schema::table('order_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('order_schedules', 'customer_confirmed_done_at')) {
                $table->timestamp('customer_confirmed_done_at')->nullable()->after('event_done_at');
            }
        });

        Schema::table('transaction_quotes', function (Blueprint $table) {
            if (!Schema::hasColumn('transaction_quotes', 'retention_percentage')) {
                $table->unsignedTinyInteger('retention_percentage')->default(0)->after('dp_percentage');
            }
            if (!Schema::hasColumn('transaction_quotes', 'retention_due_date')) {
                $table->date('retention_due_date')->nullable()->after('final_due_date');
            }
        });

        Schema::create('review_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained('reviews')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('status', 20)->default('pending'); // pending, hidden, dismissed
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // 9. P3: Disputes & Dispute Evidences
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('opened_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('status', 20)->default('open'); // open, resolved_customer, resolved_vendor, closed
            $table->text('admin_decision')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('dispute_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispute_id')->constrained('disputes')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // 10. P3: System Settings & Audit Logs
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        // 11. P3: Monetization (Plans, Subscriptions, Platform Payments)
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('target_role', 20); // vendor, pelanggan
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedInteger('package_quota')->nullable();
            $table->unsignedInteger('calculator_limit')->nullable();
            $table->text('features_summary')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->string('status', 20)->default('active'); // pending, active, expired, cancelled
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('platform_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('proof_path')->nullable();
            $table->string('status', 20)->default('pending'); // pending, verified, rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_payments');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('dispute_evidences');
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('review_reports');

        Schema::table('transaction_quotes', function (Blueprint $table) {
            $table->dropColumn(['retention_percentage', 'retention_due_date']);
        });
        Schema::table('order_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('order_schedules', 'customer_confirmed_done_at')) {
                $table->dropConstrainedForeignId('customer_confirmed_done_at');
            }
        });
        Schema::table('documentations', function (Blueprint $table) {
            if (Schema::hasColumn('documentations', 'uploaded_by')) {
                $table->dropConstrainedForeignId('uploaded_by');
            }
        });
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'is_hidden')) {
                $table->dropColumn('is_hidden');
            }
        });

        Schema::dropIfExists('package_takedowns');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('reschedule_requests');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('cancellations');
        Schema::dropIfExists('quote_cancellation_rules');

        Schema::table('vendor_availability', function (Blueprint $table) {
            if (Schema::hasColumn('vendor_availability', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
        });

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('inspiration_images');
        Schema::dropIfExists('inspirations');
        Schema::dropIfExists('calculator_logs');
    }
};
