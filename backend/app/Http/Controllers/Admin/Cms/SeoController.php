<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ApiResponder;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $seoTitle = Setting::valueFor('seo', 'global_title', config('app.name'));
        $seoDescription = Setting::valueFor('seo', 'global_description', '');
        $seoKeywords = Setting::valueFor('seo', 'global_keywords', '');
        
        $scriptHead = Setting::valueFor('seo', 'script_head', '');
        $scriptBody = Setting::valueFor('seo', 'script_body', '');

        return view('admin.cms.seo.index', compact(
            'seoTitle', 'seoDescription', 'seoKeywords', 'scriptHead', 'scriptBody'
        ));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'global_title' => ['nullable', 'string', 'max:255'],
            'global_description' => ['nullable', 'string', 'max:500'],
            'global_keywords' => ['nullable', 'string', 'max:500'],
            'script_head' => ['nullable', 'string'],
            'script_body' => ['nullable', 'string'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['group' => 'seo', 'key' => $key],
                ['value' => ['value' => $value], 'type' => 'string', 'is_public' => true]
            );
        }

        return ApiResponder::success('Configurações de SEO atualizadas com sucesso!');
    }
}
