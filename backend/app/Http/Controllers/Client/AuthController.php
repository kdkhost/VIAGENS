<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login()
    {
        return view('client.auth.login');
    }

    public function authenticate(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $customer = Customer::query()->where('email', $data['email'])->first();

        if (! $customer || ! Hash::check($data['password'], $customer->password)) {
            throw ValidationException::withMessages(['email' => 'Credenciais invalidas.']);
        }

        Auth::guard('customer')->login($customer, $request->boolean('remember'));
        $request->session()->regenerate();
        $customer->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();

        return ApiResponder::success('Login realizado com sucesso.', ['redirect' => route('client.dashboard', [], false)]);
    }

    public function register()
    {
        return view('client.auth.register');
    }

    public function forgot()
    {
        return view('client.auth.forgot');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $customer = Customer::query()->where('email', $data['email'])->first();
        if (! $customer) {
            return ApiResponder::success('Se o e-mail existir, enviaremos as instrucoes de recuperacao.');
        }

        $token = Str::random(64);
        DB::table('customer_password_reset_tokens')->updateOrInsert(
            ['email' => $customer->email],
            ['token' => Hash::make($token), 'created_at' => now()],
        );

        return ApiResponder::success('Link de recuperacao gerado com sucesso.', [
            'reset_url' => route('client.password.reset', ['token' => $token, 'email' => $customer->email], false),
        ]);
    }

    public function reset(string $token, Request $request)
    {
        return view('client.auth.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $record = DB::table('customer_password_reset_tokens')->where('email', $data['email'])->first();
        if (! $record || ! Hash::check($data['token'], $record->token)) {
            return ApiResponder::error('Token de recuperacao invalido ou expirado.', [], 422);
        }

        if ($record->created_at && now()->diffInMinutes(\Illuminate\Support\Carbon::parse($record->created_at)) > 60) {
            return ApiResponder::error('Token de recuperacao expirado.', [], 422);
        }

        $customer = Customer::query()->where('email', $data['email'])->firstOrFail();
        $customer->forceFill(['password' => $data['password']])->save();
        DB::table('customer_password_reset_tokens')->where('email', $data['email'])->delete();

        return ApiResponder::success('Senha alterada com sucesso.', ['redirect' => route('client.login', [], false)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:180'],
            'document' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $customer = Customer::query()->updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'document' => $data['document'] ?? null,
                'whatsapp' => $data['whatsapp'],
                'phone' => $data['whatsapp'],
                'password' => $data['password'],
                'status' => 'ativo',
            ],
        );

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return ApiResponder::success('Cadastro realizado com sucesso.', ['redirect' => route('client.dashboard', [], false)], 201);
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.login');
    }
}
