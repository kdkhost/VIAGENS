<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name', 160);
            $table->string('provider', 80)->index();
            $table->string('environment', 30)->default('sandbox');
            $table->json('methods')->nullable();
            $table->json('credentials')->nullable();
            $table->json('settings')->nullable();
            $table->string('webhook_secret')->nullable();
            $table->string('return_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gateway_webhook_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_gateway_id')->nullable()->constrained()->nullOnDelete();
            $table->string('provider', 80)->index();
            $table->string('event_type', 120)->nullable();
            $table->string('reference_field', 160)->default('data.id');
            $table->string('status_field', 160)->nullable();
            $table->json('status_mapping')->nullable();
            $table->string('success_status', 60)->default('approved');
            $table->string('action', 80)->default('update_payment_status');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('internal_cron_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->string('command', 180);
            $table->json('parameters')->nullable();
            $table->unsignedInteger('frequency_minutes')->default(5);
            $table->unsignedInteger('timeout_seconds')->default(120);
            $table->boolean('without_overlap')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('status', 40)->default('idle')->index();
            $table->timestamp('next_run_at')->nullable()->index();
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('last_success_at')->nullable();
            $table->timestamps();
        });

        Schema::create('internal_cron_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internal_cron_task_id')->nullable()->constrained()->nullOnDelete();
            $table->string('task_slug', 120)->index();
            $table->string('status', 40)->default('running')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->longText('output')->nullable();
            $table->longText('error')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();
        });

        Schema::create('public_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('form_type', 80)->index();
            $table->string('protocol', 50)->unique();
            $table->string('name', 180)->nullable();
            $table->string('email', 180)->nullable()->index();
            $table->string('whatsapp', 30)->nullable();
            $table->string('subject', 180)->nullable();
            $table->string('destination', 180)->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('status', 40)->default('novo')->index();
            $table->json('payload')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreignId('payment_gateway_id')->nullable()->after('finance_transaction_id')->constrained()->nullOnDelete();
            $table->string('checkout_url')->nullable()->after('ticket_url');
            $table->string('return_url')->nullable()->after('checkout_url');
            $table->timestamp('paid_at')->nullable()->after('return_url');
            $table->timestamp('expires_at')->nullable()->after('paid_at');
            $table->json('metadata')->nullable()->after('response_payload');
        });
    }

    public function down(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_gateway_id');
            $table->dropColumn(['checkout_url', 'return_url', 'paid_at', 'expires_at', 'metadata']);
        });

        Schema::dropIfExists('public_form_submissions');
        Schema::dropIfExists('internal_cron_runs');
        Schema::dropIfExists('internal_cron_tasks');
        Schema::dropIfExists('gateway_webhook_rules');
        Schema::dropIfExists('payment_gateways');
    }
};
