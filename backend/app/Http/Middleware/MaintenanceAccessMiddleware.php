<?php

namespace App\Http\Middleware;

use App\Models\MaintenanceAccessRule;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Schema::hasTable('settings') || $this->allowedRoute($request) || ! $this->maintenanceEnabled()) {
            return $next($request);
        }

        if ($request->user() || $this->isAllowed($request)) {
            return $next($request);
        }

        $device = (string) ($request->cookie('rcv_device') ?: Str::uuid());

        return response()->view('maintenance', [
            'releaseAt' => $this->setting('maintenance', 'release_at'),
            'message' => $this->setting('maintenance', 'message') ?: 'Sistema temporariamente em manutencao.',
            'device' => $device,
        ], 503)->withCookie(cookie('rcv_device', $device, 525600));
    }

    private function maintenanceEnabled(): bool
    {
        return filter_var($this->setting('maintenance', 'enabled'), FILTER_VALIDATE_BOOL);
    }

    private function setting(string $group, string $key): mixed
    {
        return Setting::valueFor($group, $key);
    }

    private function allowedRoute(Request $request): bool
    {
        return $request->is('login')
            || $request->is('logout')
            || $request->is('instalar*')
            || $request->is('admin*')
            || $request->is('build/*')
            || $request->is('assets/*')
            || $request->is('service-worker.js')
            || $request->is('manifest.webmanifest');
    }

    private function isAllowed(Request $request): bool
    {
        if (! Schema::hasTable('maintenance_access_rules')) {
            return false;
        }

        $device = (string) $request->cookie('rcv_device');

        return MaintenanceAccessRule::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($query) use ($request, $device) {
                $query->where(fn ($q) => $q->where('type', 'ip')->where('value', $request->ip()))
                    ->orWhere(fn ($q) => $q->where('type', 'device')->where('value', $device));
            })
            ->exists();
    }
}
