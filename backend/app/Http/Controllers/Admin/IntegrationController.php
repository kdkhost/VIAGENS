<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternalCronTask;
use App\Models\IntegrationWebhookLog;
use App\Models\NotificationLog;
use App\Models\PaymentGateway;
use App\Models\Setting;

class IntegrationController extends Controller
{
    public function __invoke()
    {
        return view('admin.integrations.index', [
            'mercadoPagoConfigured' => filled(config('services.mercadopago.access_token')) && filled(config('services.mercadopago.public_key')),
            'evolutionConfigured' => filled(config('services.evolution.base_url')) && filled(config('services.evolution.token')) && filled(config('services.evolution.instance')),
            'smtpConfigured' => config('mail.default') !== 'log' && filled(config('mail.mailers.smtp.host')),
            'frontendUrl' => config('app.url'),
            'webhooks' => IntegrationWebhookLog::query()->latest()->limit(40)->get(),
            'notificationLogs' => NotificationLog::query()->latest()->limit(40)->get(),
            'settings' => Setting::query()->whereIn('group', ['integrations', 'smtp', 'pwa'])->orderBy('group')->orderBy('key')->get()->groupBy('group'),
            'gateways' => PaymentGateway::query()->orderBy('sort_order')->orderBy('name')->get(),
            'cronTasks' => InternalCronTask::query()->orderBy('name')->get(),
        ]);
    }
}
