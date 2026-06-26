<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\AuditLog;
use App\Models\ChangelogEntry;
use App\Models\IntegrationWebhookLog;
use App\Models\WafEvent;

class LogController extends Controller
{
    public function __invoke()
    {
        return view('admin.logs.index', [
            'accessLogs' => AccessLog::query()->latest()->limit(80)->get(),
            'audits' => AuditLog::query()->latest()->limit(80)->get(),
            'wafEvents' => WafEvent::query()->latest()->limit(80)->get(),
            'webhooks' => IntegrationWebhookLog::query()->latest()->limit(80)->get(),
            'changelog' => ChangelogEntry::query()->latest()->limit(80)->get(),
        ]);
    }
}
