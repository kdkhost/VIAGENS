<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order')->orderBy('id', 'desc')->get();
        return view('admin.cms.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.cms.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'image_path' => ['nullable', 'string'],
            'mobile_image_path' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        if (empty($data['image_path'])) {
            return ApiResponder::error('A imagem desktop é obrigatória.');
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['order'] = $data['order'] ?? 0;

        Banner::create($data);

        return ApiResponder::success('Banner criado com sucesso!', [
            'redirect' => route('admin.cms.banners.index', [], false),
        ]);
    }

    public function edit(Banner $banner)
    {
        return view('admin.cms.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'image_path' => ['nullable', 'string'],
            'mobile_image_path' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($banner->image_path);
            $data['image_path'] = $request->file('image_path')->store('cms/banners', 'public');
        } else {
            unset($data['image_path']);
        }

        if ($request->hasFile('mobile_image_path')) {
            if ($banner->mobile_image_path) {
                Storage::disk('public')->delete($banner->mobile_image_path);
            }
            $data['mobile_image_path'] = $request->file('mobile_image_path')->store('cms/banners', 'public');
        } else {
            unset($data['mobile_image_path']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['order'] = $data['order'] ?? 0;

        $banner->update($data);

        return ApiResponder::success('Banner atualizado com sucesso!', [
            'redirect' => route('admin.cms.banners.index', [], false),
        ]);
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image_path);
        if ($banner->mobile_image_path) {
            Storage::disk('public')->delete($banner->mobile_image_path);
        }
        $banner->delete();

        return ApiResponder::success('Banner excluído com sucesso!');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif'],
        ]);

        $path = $request->file('file')->store('cms/banners', 'public');

        return ApiResponder::success('Imagem enviada com sucesso.', [
            'path' => $path,
            'url' => Storage::url($path),
        ], 201);
    }
}
