<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('document', 30)->nullable()->after('phone');
            $table->string('preferred_theme', 20)->default('light')->after('password');
            $table->boolean('force_password_change')->default(false)->after('preferred_theme');
            $table->string('two_factor_secret')->nullable()->after('force_password_change');
            $table->timestamp('blocked_until')->nullable()->after('two_factor_secret');
            $table->timestamp('last_login_at')->nullable()->after('blocked_until');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 80)->index();
            $table->string('key', 120);
            $table->json('value')->nullable();
            $table->string('type', 40)->default('string');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
            $table->unique(['group', 'key']);
        });

        Schema::create('erp_modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 160);
            $table->string('group', 80)->index();
            $table->string('icon', 80)->default('bi-grid');
            $table->json('fields');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('erp_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('erp_module_id')->constrained('erp_modules')->cascadeOnDelete();
            $table->string('module_slug', 120)->index();
            $table->string('code', 60)->nullable()->index();
            $table->string('title', 220);
            $table->string('status', 60)->default('ativo')->index();
            $table->decimal('amount', 14, 2)->nullable();
            $table->date('starts_on')->nullable()->index();
            $table->date('ends_on')->nullable();
            $table->json('data');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['module_slug', 'status']);
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('document', 30)->nullable()->index();
            $table->string('email', 180)->nullable()->index();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('passport', 40)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('zip_code', 12)->nullable();
            $table->string('address')->nullable();
            $table->string('number', 30)->nullable();
            $table->string('district', 120)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 2)->nullable();
            $table->json('preferences')->nullable();
            $table->string('status', 40)->default('ativo');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('finance_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();
            $table->string('description');
            $table->decimal('amount', 14, 2);
            $table->date('due_date')->index();
            $table->date('paid_at')->nullable();
            $table->string('payment_method', 40)->nullable();
            $table->string('cost_center', 120)->nullable();
            $table->string('status', 40)->default('pendente')->index();
            $table->string('gateway', 80)->nullable();
            $table->string('gateway_reference', 120)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 40)->index();
            $table->string('slug', 120)->unique();
            $table->string('name', 180);
            $table->string('subject')->nullable();
            $table->longText('body');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel', 40)->index();
            $table->string('recipient');
            $table->string('status', 40)->default('pendente')->index();
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('email_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('to_email');
            $table->string('to_name')->nullable();
            $table->string('subject');
            $table->longText('html_body');
            $table->string('status', 40)->default('pendente')->index();
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('calendar_sources', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('color', 20)->default('#0d6efd');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_source_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('all_day')->default(false);
            $table->string('recurrence_rule')->nullable();
            $table->string('location')->nullable();
            $table->string('color', 20)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('upload_assets', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 60)->default('public');
            $table->string('original_name');
            $table->string('stored_name');
            $table->string('path');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('extension', 20);
            $table->string('converted_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80)->index();
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('successful')->default(false);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('waf_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('type', 60)->index();
            $table->string('pattern');
            $table->string('action', 40)->default('block');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('score')->default(10);
            $table->timestamps();
        });

        Schema::create('waf_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waf_rule_id')->nullable()->constrained()->nullOnDelete();
            $table->string('risk', 80)->index();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('path')->nullable();
            $table->string('method', 10)->nullable();
            $table->string('action', 40)->default('blocked');
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event', 80)->index();
            $table->string('source', 80)->nullable()->index();
            $table->string('campaign', 120)->nullable();
            $table->decimal('value', 14, 2)->nullable();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('protocol', 40)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject');
            $table->string('priority', 40)->default('media');
            $table->string('status', 40)->default('aberto')->index();
            $table->longText('description')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('support_ticket_id')->nullable()->constrained()->nullOnDelete();
            $table->longText('message');
            $table->json('attachments')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('changelog_entries', function (Blueprint $table) {
            $table->id();
            $table->string('version', 40);
            $table->string('category', 40);
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('changelog_entries');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('waf_events');
        Schema::dropIfExists('waf_rules');
        Schema::dropIfExists('access_logs');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('upload_assets');
        Schema::dropIfExists('calendar_events');
        Schema::dropIfExists('calendar_sources');
        Schema::dropIfExists('email_queue');
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('finance_transactions');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('erp_records');
        Schema::dropIfExists('erp_modules');
        Schema::dropIfExists('settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'document',
                'preferred_theme',
                'force_password_change',
                'two_factor_secret',
                'blocked_until',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
