<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UploadAsset;
use App\Services\ApiResponder;
use App\Services\UploadProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function index()
    {
        return view('admin.uploads.index', [
            'assets' => UploadAsset::query()->latest()->limit(24)->get(),
        ]);
    }

    public function create()
    {
        return view('admin.uploads.create');
    }

    public function store(Request $request, UploadProcessor $processor)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:20480', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,mp4,mov'],
        ]);

        $asset = $processor->handle($request->file('file'), $request->user()?->id);

        return ApiResponder::success('Upload realizado com sucesso.', ['asset' => $asset], 201);
    }

    public function destroy(UploadAsset $asset)
    {
        Storage::disk($asset->disk)->delete(array_filter([$asset->path, $asset->converted_path]));
        $asset->delete();

        return ApiResponder::success('Arquivo removido com sucesso.');
    }
}
