<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit()
    {
        $customer = auth('customer')->user();

        return view('client.profile.edit', compact('customer'));
    }

    public function update(Request $request)
    {
        $customer = auth('customer')->user();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:180'],
            'email'      => ['required', 'email', 'max:180'],
            'whatsapp'   => ['nullable', 'string', 'max:30'],
            'document'   => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date'],
            'zip_code'   => ['nullable', 'string', 'max:10'],
            'address'    => ['nullable', 'string', 'max:200'],
            'number'     => ['nullable', 'string', 'max:20'],
            'district'   => ['nullable', 'string', 'max:100'],
            'city'       => ['nullable', 'string', 'max:100'],
            'state'      => ['nullable', 'string', 'max:2'],
            'avatar'     => ['nullable', 'string'],
        ]);

        if (!empty($data['avatar'])) {
            if ($customer->avatar && $customer->avatar !== $data['avatar']) {
                Storage::disk('public')->delete($customer->avatar);
            }
        }

        $customer->forceFill($data)->save();

        return ApiResponder::success('Perfil atualizado com sucesso.');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp,gif'],
        ]);

        $path = $request->file('file')->store('avatars', 'public');

        return ApiResponder::success('Avatar enviado com sucesso.', [
            'path' => $path,
            'url' => Storage::url($path),
        ], 201);
    }

    public function updatePassword(Request $request)
    {
        $customer = auth('customer')->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($data['current_password'], $customer->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'A senha atual está incorreta.',
            ]);
        }

        $customer->forceFill(['password' => $data['password']])->save();

        return ApiResponder::success('Senha alterada com sucesso.');
    }
}
