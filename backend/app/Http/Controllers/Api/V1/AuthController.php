<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiResponder;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request, JwtService $jwt)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return ApiResponder::error('Credenciais invalidas.', [], 401);
        }

        return ApiResponder::success('Autenticado com sucesso.', [
            'token_type' => 'Bearer',
            'access_token' => $jwt->issue($user),
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    public function me(Request $request)
    {
        return ApiResponder::success('Usuario autenticado.', [
            'user' => $request->user()->only(['id', 'name', 'email']),
        ]);
    }
}
