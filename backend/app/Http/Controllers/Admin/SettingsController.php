<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => Setting::query()->orderBy('group')->orderBy('key')->get()->groupBy('group'),
        ]);
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group' => ['required', 'string', 'max:80'],
            'key' => ['required', 'string', 'max:120'],
            'value' => ['nullable'],
            'type' => ['required', 'string', 'max:40'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $setting = Setting::query()->updateOrCreate(
            ['group' => $data['group'], 'key' => $data['key']],
            [
                'value' => ['value' => $data['value'] ?? null],
                'type' => $data['type'],
                'is_public' => $request->boolean('is_public'),
            ],
        );

        return ApiResponder::success('Configuracao salva com sucesso.', [
            'setting' => $setting,
            'redirect' => route('admin.settings.index', [], false),
        ]);
    }

    public function appearance()
    {
        $appName = Setting::valueFor('general', 'app_name', config('app.name'));
        $logo = Setting::valueFor('general', 'logo');
        $favicon = Setting::valueFor('general', 'favicon');

        return view('admin.settings.appearance', compact('appName', 'logo', 'favicon'));
    }

    public function updateAppearance(Request $request)
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'logo'     => ['nullable', 'string'],
            'favicon'  => ['nullable', 'string'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
        ]);

        Setting::updateOrCreate(
            ['group' => 'general', 'key' => 'app_name'],
            ['value' => ['value' => $data['app_name']], 'type' => 'string', 'is_public' => true]
        );

        if ($request->boolean('remove_logo')) {
            $oldLogo = Setting::valueFor('general', 'logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            Setting::where('group', 'general')->where('key', 'logo')->delete();
        } elseif (!empty($data['logo'])) {
            $oldLogo = Setting::valueFor('general', 'logo');
            if ($oldLogo && $oldLogo !== $data['logo']) {
                Storage::disk('public')->delete($oldLogo);
            }
            Setting::updateOrCreate(
                ['group' => 'general', 'key' => 'logo'],
                ['value' => ['value' => $data['logo']], 'type' => 'image', 'is_public' => true]
            );
        }

        if ($request->boolean('remove_favicon')) {
            $oldFavicon = Setting::valueFor('general', 'favicon');
            if ($oldFavicon) {
                Storage::disk('public')->delete($oldFavicon);
            }
            Setting::where('group', 'general')->where('key', 'favicon')->delete();
        } elseif (!empty($data['favicon'])) {
            $oldFavicon = Setting::valueFor('general', 'favicon');
            if ($oldFavicon && $oldFavicon !== $data['favicon']) {
                Storage::disk('public')->delete($oldFavicon);
            }
            Setting::updateOrCreate(
                ['group' => 'general', 'key' => 'favicon'],
                ['value' => ['value' => $data['favicon']], 'type' => 'image', 'is_public' => true]
            );
        }

        return ApiResponder::success('Aparência atualizada com sucesso.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,ico'],
        ]);

        $path = $request->file('file')->store('settings', 'public');

        return ApiResponder::success('Imagem enviada com sucesso.', [
            'path' => $path,
            'url' => Storage::url($path),
        ], 201);
    }

    public function updateTheme(Request $request)
    {
        $data = $request->validate([
            'theme' => ['required', 'in:light,dark'],
        ]);

        $request->user()->forceFill([
            'preferred_theme' => $data['theme'],
        ])->save();

        return ApiResponder::success('Tema atualizado com sucesso.', [
            'theme' => $data['theme'],
        ]);
    }

    public function update(Request $request, Setting $setting)
    {
        $data = $request->validate([
            'group' => ['required', 'string', 'max:80'],
            'key' => ['required', 'string', 'max:120'],
            'value' => ['nullable'],
            'type' => ['required', 'string', 'max:40'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $setting->update([
            'group' => $data['group'],
            'key' => $data['key'],
            'value' => ['value' => $data['value'] ?? null],
            'type' => $data['type'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return ApiResponder::success('Configuração atualizada com sucesso.', [
            'setting' => $setting->fresh(),
            'redirect' => route('admin.settings.index', [], false),
        ]);
    }

    public function destroy(Setting $setting)
    {
        $setting->delete();

        return ApiResponder::success('Configuração excluída com sucesso.', [
            'redirect' => route('admin.settings.index', [], false),
        ]);
    }

    public function updateGeneral(Request $request)
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_legal_name' => ['nullable', 'string', 'max:255'],
            'support_whatsapp' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(
                    ['group' => 'general', 'key' => $key],
                    ['value' => ['value' => $value], 'type' => 'string', 'is_public' => true]
                );
            }
        }

        return ApiResponder::success('Configurações gerais atualizadas com sucesso.');
    }

    public function updateSystem(Request $request)
    {
        $data = $request->validate([
            'timezone' => ['required', 'string', 'max:50'],
            'locale' => ['required', 'string', 'max:10'],
            'maintenance_mode' => ['required', 'boolean'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['group' => 'system', 'key' => $key],
                ['value' => ['value' => $value], 'type' => 'string', 'is_public' => false]
            );
        }

        return ApiResponder::success('Configurações de sistema atualizadas com sucesso.');
    }

    public function updateEmail(Request $request)
    {
        $data = $request->validate([
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:,tls,ssl'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(
                    ['group' => 'email', 'key' => $key],
                    ['value' => ['value' => $value], 'type' => 'string', 'is_public' => false]
                );
            }
        }

        return ApiResponder::success('Configurações de email atualizadas com sucesso.');
    }
}
