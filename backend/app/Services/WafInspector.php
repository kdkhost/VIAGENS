<?php

namespace App\Services;

use App\Models\WafRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class WafInspector
{
    /** @return array{blocked: bool, risk: string, rule: WafRule|null, details: array<string, mixed>} */
    public function inspect(Request $request): array
    {
        $payload = $this->payload($request);

        foreach ($this->defaultPatterns() as $risk => $pattern) {
            if (preg_match($pattern, $payload)) {
                return [
                    'blocked' => true,
                    'risk' => $risk,
                    'rule' => null,
                    'details' => ['pattern' => $pattern],
                ];
            }
        }

        if (! Schema::hasTable('waf_rules')) {
            return ['blocked' => false, 'risk' => 'not_installed', 'rule' => null, 'details' => []];
        }

        foreach (WafRule::query()->where('is_active', true)->get() as $rule) {
            $pattern = '/'.$rule->pattern.'/iu';
            if (@preg_match($pattern, $payload)) {
                return [
                    'blocked' => $rule->action === 'block',
                    'risk' => $rule->type,
                    'rule' => $rule,
                    'details' => ['pattern' => $rule->pattern, 'score' => $rule->score],
                ];
            }
        }

        return ['blocked' => false, 'risk' => 'clean', 'rule' => null, 'details' => []];
    }

    private function payload(Request $request): string
    {
        $parts = [
            $request->path(),
            $request->getQueryString() ?? '',
            json_encode($request->except(['password', 'password_confirmation', '_token']), JSON_UNESCAPED_SLASHES) ?: '',
            (string) $request->userAgent(),
        ];

        return mb_strtolower(implode(' ', $parts));
    }

    /** @return array<string, string> */
    private function defaultPatterns(): array
    {
        return [
            'sql_injection' => '/(\bunion\b.+\bselect\b|sleep\s*\(|benchmark\s*\(|information_schema|or\s+1\s*=\s*1)/iu',
            'xss' => '/(<script|javascript:|onerror\s*=|onload\s*=|<iframe)/iu',
            'rce' => '/(\bsystem\s*\(|\bexec\s*\(|\bshell_exec\s*\(|passthru\s*\(|\$\(|`.+`)/iu',
            'directory_traversal' => '/(\.\.\/|\.\.\\\\|%2e%2e%2f|etc\/passwd|boot\.ini)/iu',
            'ssrf' => '/(169\.254\.169\.254|metadata\.google\.internal)/iu',
        ];
    }
}
