<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.cms.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:pages,slug'],
            'content' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        
        // Check for generated slug uniqueness
        if (Page::where('slug', $data['slug'])->exists()) {
            $data['slug'] .= '-' . time();
        }

        $data['is_published'] = $request->boolean('is_published', true);

        Page::create($data);

        return ApiResponder::success('Página criada com sucesso!', [
            'redirect' => route('admin.cms.pages.index', [], false),
        ]);
    }

    public function edit(Page $page)
    {
        return view('admin.cms.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:pages,slug,' . $page->id],
            'content' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        $data['slug'] = Str::slug($data['slug']);
        $data['is_published'] = $request->boolean('is_published');

        $page->update($data);

        return ApiResponder::success('Página atualizada com sucesso!', [
            'redirect' => route('admin.cms.pages.index', [], false),
        ]);
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return ApiResponder::success('Página excluída com sucesso!');
    }
}
