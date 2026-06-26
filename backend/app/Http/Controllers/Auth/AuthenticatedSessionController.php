<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request)
    {
        $a = random_int(2, 9);
        $b = random_int(2, 9);
        $request->session()->put('captcha_answer', $a + $b);

        return view('auth.login', [
            'captchaQuestion' => $a.' + '.$b,
            'greeting' => $this->greeting(),
        ]);
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required'],
        ]);

        if ((string) $request->session()->get('captcha_answer') !== (string) $credentials['captcha']) {
            $this->logAccess($request, false, 'Captcha invalido');

            if ($this->wantsJsonResponse($request)) {
                return ApiResponder::error('Captcha invalido.', ['captcha' => ['Informe o resultado correto.']], 422);
            }

            return back()
                ->withErrors(['captcha' => 'Informe o resultado correto.'])
                ->withInput($request->except(['password', 'captcha']));
        }

        $user = \App\Models\User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $this->logAccess($request, false, 'Credenciais invalidas');

            if ($this->wantsJsonResponse($request)) {
                return ApiResponder::error('Credenciais invalidas.', ['email' => ['Credenciais invalidas.']], 422);
            }

            throw ValidationException::withMessages(['email' => 'Credenciais invalidas.']);
        }

        if ($user->blocked_until && $user->blocked_until->isFuture()) {
            $this->logAccess($request, false, 'Usuario bloqueado');

            if ($this->wantsJsonResponse($request)) {
                return ApiResponder::error('Usuario bloqueado temporariamente.', [], 423);
            }

            return back()
                ->withErrors(['email' => 'Usuario bloqueado temporariamente.'])
                ->withInput($request->except(['password', 'captcha']));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();
        $this->logAccess($request, true, null, $user->id);

        if (! $this->wantsJsonResponse($request)) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return ApiResponder::success('Login realizado com sucesso.', [
            'redirect' => route('admin.dashboard', [], false),
            'force_password_change' => $user->force_password_change,
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function logAccess(Request $request, bool $successful, ?string $reason, ?int $userId = null): void
    {
        AccessLog::query()->create([
            'user_id' => $userId,
            'email' => $request->input('email'),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            'successful' => $successful,
            'reason' => $reason,
        ]);
    }

    private function wantsJsonResponse(Request $request): bool
    {
        return $request->expectsJson() || $request->ajax();
    }

    private function greeting(): string
    {
        $hour = (int) now()->format('H');

        return match (true) {
            $hour < 12 => 'Bom dia',
            $hour < 18 => 'Boa tarde',
            default => 'Boa noite',
        };
    }
}
