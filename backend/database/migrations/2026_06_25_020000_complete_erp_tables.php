<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
        });

        Schema::create('customer_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('protocol', 40)->unique();
            $table->string('name', 180);
            $table->string('email', 180)->nullable();
            $table->string('whatsapp', 30);
            $table->string('destination', 160);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('travelers')->default(1);
            $table->decimal('budget', 14, 2)->nullable();
            $table->string('source', 80)->default('site');
            $table->string('status', 40)->default('novo')->index();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('erp_record_id')->nullable()->constrained('erp_records')->nullOnDelete();
            $table->string('code', 60)->unique();
            $table->string('title');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->unsignedInteger('travelers')->default(1);
            $table->decimal('gross_amount', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->string('status', 40)->default('orcamento')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('finance_transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->string('gateway', 60)->default('mercadopago');
            $table->string('method', 40)->index();
            $table->string('status', 60)->default('pending')->index();
            $table->decimal('amount', 14, 2);
            $table->unsignedInteger('installments')->default(1);
            $table->string('gateway_payment_id')->nullable()->index();
            $table->string('external_reference', 120)->nullable()->index();
            $table->string('payer_email')->nullable();
            $table->string('payer_document')->nullable();
            $table->string('pix_qr_code')->nullable();
            $table->longText('pix_qr_code_base64')->nullable();
            $table->string('ticket_url')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->timestamps();
        });

        Schema::create('integration_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 60)->index();
            $table->string('event_type', 120)->nullable();
            $table->string('external_id', 160)->nullable()->index();
            $table->string('status', 40)->default('received');
            $table->json('headers')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->morphs('subscribable');
            $table->string('endpoint', 1000);
            $table->string('public_key')->nullable();
            $table->string('auth_token')->nullable();
            $table->string('content_encoding', 40)->default('aes128gcm');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['subscribable_type', 'subscribable_id', 'endpoint'], 'push_subscription_unique');
        });

        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->morphs('notifiable');
            $table->string('category', 80)->default('sistema')->index();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('url')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_access_rules', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index();
            $table->string('value');
            $table->string('label')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_access_rules');
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('push_subscriptions');
        Schema::dropIfExists('integration_webhook_logs');
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('quote_requests');
        Schema::dropIfExists('customer_password_reset_tokens');

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'password',
                'remember_token',
                'email_verified_at',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
