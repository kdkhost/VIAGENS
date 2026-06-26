<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\ApiResponder;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class JwtAuthenticate
{
    public function __construct(private readonly JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (! $token) {
            return ApiResponder::error('Token JWT nao informado.', [], 401);
        }

        try {
            $payload = $this->jwt->decode($token);
            $user = User::query()->find($payload['sub'] ?? null);
        } catch (Throwable) {
            return ApiResponder::error('Token JWT invalido ou expirado.', [], 401);
        }

        if (! $user) {
            return ApiResponder::error('Usuario nao encontrado.', [], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
