<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ErpRecord;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ApiResponder;

class CmsPublicController extends Controller
{
    public function index()
    {
        // 1. Configurações Globais de Aparência
        $logo = Setting::valueFor('general', 'logo');
        $favicon = Setting::valueFor('general', 'favicon');
        
        $appearance = [
            'app_name' => Setting::valueFor('general', 'app_name', config('app.name')),
            'logo' => $logo ? asset('storage/' . $logo) : null,
            'favicon' => $favicon ? asset('storage/' . $favicon) : null,
            'primary_color' => Setting::valueFor('brand', 'primary_color', '#0f766e'),
            'secondary_color' => Setting::valueFor('brand', 'secondary_color', '#d4af37'),
            'maps_embed' => Setting::valueFor('integrations', 'maps_embed', 'Rio de Janeiro, RJ'),
        ];

        // 2. SEO e Scripts de Rastreamento Globais
        $seo = [
            'global_title' => Setting::valueFor('seo', 'global_title', config('app.name')),
            'global_description' => Setting::valueFor('seo', 'global_description', ''),
            'global_keywords' => Setting::valueFor('seo', 'global_keywords', ''),
            'script_head' => Setting::valueFor('seo', 'script_head', ''),
            'script_body' => Setting::valueFor('seo', 'script_body', ''),
        ];

        // 3. Banners ativos e ordenados
        $banners = Banner::where('is_active', true)
            ->orderBy('order')
            ->orderBy('id', 'desc')
            ->get();

        // 4. Páginas publicadas para navegação ou mapa do site
        $pages = Page::where('is_published', true)
            ->get(['id', 'title', 'slug', 'meta_description']);

        // 5. Registros do ERP em Destaque (Pacotes, Excursões, Cruzeiros, Hospedagens, Blog)
        $packages = ErpRecord::where('module_slug', 'pacotes')
            ->where('status', 'ativo')
            ->latest()
            ->limit(6)
            ->get();

        $excursions = ErpRecord::where('module_slug', 'excursoes')
            ->where('status', 'ativo')
            ->latest()
            ->limit(6)
            ->get();

        $cruises = ErpRecord::where('module_slug', 'cruzeiros')
            ->where('status', 'ativo')
            ->latest()
            ->limit(6)
            ->get();

        $accommodations = ErpRecord::where('module_slug', 'hospedagens')
            ->where('status', 'ativo')
            ->latest()
            ->limit(6)
            ->get();

        $blogPosts = ErpRecord::where('module_slug', 'blog')
            ->where('status', 'ativo')
            ->latest()
            ->limit(6)
            ->get();

        $destinations = ErpRecord::where('module_slug', 'destinos')
            ->where('status', 'ativo')
            ->latest()
            ->limit(12)
            ->get();

        $promotions = ErpRecord::where('module_slug', 'promocoes')
            ->where('status', 'ativo')
            ->latest()
            ->limit(12)
            ->get();

        return ApiResponder::success('Dados do CMS carregados.', [
            'appearance' => $appearance,
            'seo' => $seo,
            'banners' => $banners,
            'pages' => $pages,
            'packages' => $packages,
            'excursions' => $excursions,
            'cruises' => $cruises,
            'accommodations' => $accommodations,
            'blog_posts' => $blogPosts,
            'destinations' => $destinations,
            'promotions' => $promotions,
        ]);
    }

    public function getPage(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (! $page) {
            return ApiResponder::error('Página não encontrada.', [], 404);
        }

        return ApiResponder::success('Página carregada com sucesso.', [
            'page' => $page,
        ]);
    }
}
