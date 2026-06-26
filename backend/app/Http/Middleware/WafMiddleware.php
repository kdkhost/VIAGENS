<?php

namespace App\Http\Middleware;

use App\Models\WafEvent;
use App\Services\ApiResponder;
use App\Services\WafInspector;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class WafMiddleware
{
    public function __construct(private readonly WafInspector $inspector)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('up') || $request->is('build/*')) {
            return $next($request);
        }

        $inspection = $this->inspector->inspect($request);

        if ($inspection['blocked']) {
            if (Schema::hasTable('waf_events')) {
                WafEvent::query()->create([
                    'waf_rule_id' => $inspection['rule']?->id,
                    'risk' => $inspection['risk'],
                    'ip_address' => $request->ip(),
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'action' => 'blocked',
                    'payload' => $inspection['details'],
                ]);
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponder::error('Requisicao bloqueada pelo firewall de aplicacao.', ['risk' => $inspection['risk']], 403);
            }

            abort(403, 'Requisicao bloqueada pelo firewall de aplicacao.');
        }

        return $next($request);
    }
}
