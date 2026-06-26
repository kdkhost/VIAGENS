<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceAccessRule;
use App\Models\Setting;
use App\Services\ApiResponder;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        return view('admin.maintenance.index', [
            'rules' => MaintenanceAccessRule::query()->latest()->get(),
            'enabled' => $this->setting('maintenance', 'enabled'),
            'releaseAt' => $this->setting('maintenance', 'release_at'),
            'message' => $this->setting('maintenance', 'message'),
        ]);
    }

    public function edit()
    {
        return view('admin.maintenance.edit', [
            'enabled' => $this->setting('maintenance', 'enabled'),
            'releaseAt' => $this->setting('maintenance', 'release_at'),
            'message' => $this->setting('maintenance', 'message'),
        ]);
    }

    public function createRule()
    {
        return view('admin.maintenance.create-rule');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'release_at' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);
        $data['enabled'] = $request->boolean('enabled');

        foreach ($data as $key => $value) {
            Setting::query()->updateOrCreate(
                ['group' => 'maintenance', 'key' => $key],
                ['value' => ['value' => $value], 'type' => $key === 'enabled' ? 'boolean' : 'string', 'is_public' => false],
            );
        }

        return ApiResponder::success('Manutencao atualizada com sucesso.', [
            'redirect' => route('admin.maintenance.index', [], false),
        ]);
    }

    public function storeRule(Request $request)
    {
        $rule = MaintenanceAccessRule::query()->create($request->validate([
            'type' => ['required', 'in:ip,device'],
            'value' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]) + ['is_active' => true]);

        return ApiResponder::success('Liberacao cadastrada com sucesso.', [
            'rule' => $rule,
            'redirect' => route('admin.maintenance.index', [], false),
        ], 201);
    }

    private function setting(string $group, string $key): mixed
    {
        return Setting::valueFor($group, $key);
    }
}
