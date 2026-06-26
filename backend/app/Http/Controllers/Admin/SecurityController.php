<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\AuditLog;
use App\Models\WafEvent;
use App\Models\WafRule;
use App\Services\ApiResponder;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function index()
    {
        return view('admin.security.index', [
            'rules' => WafRule::query()->latest()->get(),
            'events' => WafEvent::query()->latest()->limit(50)->get(),
            'accessLogs' => AccessLog::query()->latest()->limit(20)->get(),
            'audits' => AuditLog::query()->latest()->limit(20)->get(),
        ]);
    }

    public function createRule()
    {
        return view('admin.security.create-rule');
    }

    public function storeRule(Request $request)
    {
        $rule = WafRule::query()->create($request->validate([
            'name' => ['required', 'string', 'max:160'],
            'type' => ['required', 'string', 'max:60'],
            'pattern' => ['required', 'string', 'max:255'],
            'action' => ['required', 'in:block,log'],
            'score' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]) + ['is_active' => true]);

        return ApiResponder::success('Regra WAF cadastrada com sucesso.', [
            'rule' => $rule,
            'redirect' => route('admin.security.index', [], false),
        ], 201);
    }
}
