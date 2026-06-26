<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class JwtService
{
    public function issue(User $user): string
    {
        $now = Carbon::now();
        $ttl = (int) config('services.jwt.ttl', env('JWT_TTL_MINUTES', 120));

        return JWT::encode([
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'jti' => (string) Str::uuid(),
            'iat' => $now->timestamp,
            'nbf' => $now->timestamp,
            'exp' => $now->copy()->addMinutes($ttl)->timestamp,
            'name' => $user->name,
            'email' => $user->email,
        ], $this->secret(), 'HS256');
    }

    /** @return array<string, mixed> */
    public function decode(string $token): array
    {
        return (array) JWT::decode($token, new Key($this->secret(), 'HS256'));
    }

    private function secret(): string
    {
        $secret = (string) (env('JWT_SECRET') ?: config('app.key'));

        if ($secret === '') {
            throw new RuntimeException('JWT_SECRET ou APP_KEY nao configurado.');
        }

        return $secret;
    }
}
