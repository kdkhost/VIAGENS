@inject('registry', 'App\Services\ModuleRegistry')
@php
    $navbarNotifications = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('system_notifications') && auth()->check()) {
        $navbarNotifications = \App\Models\SystemNotification::query()
            ->where('notifiable_type', \App\Models\User::class)
            ->where('notifiable_id', auth()->id())
            ->latest()
            ->limit(5)
            ->get();
    }
    $unreadNotifications = $navbarNotifications->whereNull('read_at')->count();
    $normalizeLocalUrl = function (?string $url, string $fallback): string {
        $value = $url ?: $fallback;
        $parts = parse_url($value);
        $host = $parts['host'] ?? null;

        if ($host && in_array($host, ['127.0.0.1', 'localhost', request()->getHost()], true)) {
            return ($parts['path'] ?? '/')
                .(isset($parts['query']) ? '?'.$parts['query'] : '')
                .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
        }

        return $value;
    };
    $currentModuleSlug = request()->route('module');
    $moduleGroupIcons = [
        'Comercial' => 'bi-people',
        'Produtos' => 'bi-suitcase-lg',
        'Operacao' => 'bi-kanban',
        'Financeiro' => 'bi-cash-coin',
        'Gestao' => 'bi-bar-chart',
        'Marketing' => 'bi-megaphone',
        'Atendimento' => 'bi-headset',
    ];
    $systemMenuGroups = [
        'Site / CMS' => [
            ['label' => 'Banners', 'route' => 'admin.cms.banners.index', 'patterns' => ['admin.cms.banners.*'], 'icon' => 'bi-images'],
            ['label' => 'Páginas Dinâmicas', 'route' => 'admin.cms.pages.index', 'patterns' => ['admin.cms.pages.*'], 'icon' => 'bi-file-earmark-text'],
            ['label' => 'SEO & Scripts', 'route' => 'admin.cms.seo.index', 'patterns' => ['admin.cms.seo.*'], 'icon' => 'bi-google'],
        ],
        'Operacao diaria' => [
            ['label' => 'Operacao', 'route' => 'admin.operations.index', 'patterns' => ['admin.operations.*'], 'icon' => 'bi-kanban'],
            ['label' => 'FullCalendar 6', 'route' => 'admin.calendar.index', 'patterns' => ['admin.calendar.*'], 'icon' => 'bi-calendar3'],
            ['label' => 'Uploads', 'route' => 'admin.uploads.index', 'patterns' => ['admin.uploads.*'], 'icon' => 'bi-cloud-arrow-up'],
        ],
        'Inteligencia' => [
            ['label' => 'Analytics', 'route' => 'admin.analytics.index', 'patterns' => ['admin.analytics.*'], 'icon' => 'bi-graph-up-arrow'],
            ['label' => 'Notificacoes', 'route' => 'admin.notifications.index', 'patterns' => ['admin.notifications.*'], 'icon' => 'bi-bell'],
            ['label' => 'Cron interno', 'route' => 'admin.crons.index', 'patterns' => ['admin.crons.*'], 'icon' => 'bi-clock-history'],
        ],
        'Administracao' => [
            ['label' => 'Aparencia', 'route' => 'admin.settings.appearance', 'patterns' => ['admin.settings.appearance*'], 'icon' => 'bi-image'],
            ['label' => 'Integracoes/API', 'route' => 'admin.integrations.index', 'patterns' => ['admin.integrations.*'], 'icon' => 'bi-plug'],
            ['label' => 'Gateways', 'route' => 'admin.gateways.index', 'patterns' => ['admin.gateways.*'], 'icon' => 'bi-credit-card-2-front'],
            ['label' => 'Configuracoes', 'route' => 'admin.settings.index', 'patterns' => ['admin.settings.index', 'admin.settings.create'], 'icon' => 'bi-sliders'],
            ['label' => 'Logs/Auditoria', 'route' => 'admin.logs.index', 'patterns' => ['admin.logs.*'], 'icon' => 'bi-clipboard-data'],
            ['label' => 'Manutencao', 'route' => 'admin.maintenance.index', 'patterns' => ['admin.maintenance.*'], 'icon' => 'bi-cone-striped'],
            ['label' => 'Seguranca/WAF', 'route' => 'admin.security.index', 'patterns' => ['admin.security.*'], 'icon' => 'bi-shield-lock'],
        ],
    ];
    $systemGroupIcons = [
        'Site / CMS' => 'bi-globe',
        'Operacao diaria' => 'bi-grid-1x2',
        'Inteligencia' => 'bi-lightning-charge',
        'Administracao' => 'bi-gear',
    ];
    $isSystemItemActive = fn (array $item) => request()->routeIs(...$item['patterns']);
    $isSystemGroupActive = fn (array $items) => collect($items)->contains(fn (array $item) => $isSystemItemActive($item));
    $isModuleActive = fn (string $slug) => request()->routeIs('admin.modules.*') && $currentModuleSlug === $slug;

    $appName = \App\Models\Setting::valueFor('general', 'app_name', config('app.name'));
    $appLogo = \App\Models\Setting::valueFor('general', 'logo');
    $appFavicon = \App\Models\Setting::valueFor('general', 'favicon');
@endphp
<!doctype html>
<html lang="pt-BR" data-bs-theme="{{ auth()->user()->preferred_theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="/manifest.webmanifest">
    @if($appFavicon)
        <link rel="icon" href="{{ asset('storage/' . $appFavicon) }}">
    @endif
    <title>@yield('title', 'Painel') - {{ $appName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body shadow-sm">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" title="Menu"><i class="bi bi-list"></i></a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <button
                        class="btn btn-outline-secondary btn-sm"
                        data-theme-toggle
                        data-theme-url="{{ route('admin.theme.update') }}"
                        type="button"
                        title="Alternar tema"
                        aria-label="Alternar tema"
                        aria-pressed="{{ (auth()->user()->preferred_theme ?? 'light') === 'dark' ? 'true' : 'false' }}"
                    >
                        <i class="bi {{ (auth()->user()->preferred_theme ?? 'light') === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}" aria-hidden="true"></i>
                    </button>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#" title="Notificacoes">
                        <i class="bi bi-bell"></i>
                        @if($unreadNotifications > 0)
                            <span class="navbar-badge badge text-bg-warning">{{ $unreadNotifications }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <span class="dropdown-item dropdown-header">Central de notificacoes</span>
                        <div class="dropdown-divider"></div>
                        @forelse($navbarNotifications as $notification)
                            <a href="{{ $normalizeLocalUrl($notification->url, route('admin.notifications.index', [], false)) }}" class="dropdown-item">
                                <i class="bi bi-bell me-2"></i>{{ \Illuminate\Support\Str::limit($notification->title, 44) }}
                            </a>
                        @empty
                            <span class="dropdown-item text-muted">Nenhuma notificacao.</span>
                        @endforelse
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.notifications.index') }}" class="dropdown-item dropdown-footer">Ver todas</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                        <i class="bi bi-person-circle"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sair</button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                @if($appLogo)
                    <span class="brand-image d-inline-grid place-items-center"><img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" style="max-height: 33px;" class="img-fluid"></span>
                @else
                    <span class="brand-image d-inline-grid place-items-center"><i class="bi bi-compass text-gold fs-4"></i></span>
                @endif
                <span class="brand-text">{{ $appName }}</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-header">Modulos ERP</li>
                    @foreach($registry->grouped() as $group => $modules)
                        @php
                            $groupActive = $modules->contains(fn ($menuModule) => $isModuleActive($menuModule->slug));
                            $groupIcon = $moduleGroupIcons[$group] ?? 'bi-folder2-open';
                        @endphp
                        <li class="nav-item {{ $groupActive ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $groupActive ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $groupIcon }}"></i>
                                <p>
                                    {{ $group }}
                                    <span class="badge text-bg-secondary ms-2">{{ $modules->count() }}</span>
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @foreach($modules as $menuModule)
                                    <li class="nav-item">
                                        <a href="{{ route('admin.modules.index', $menuModule->slug) }}" class="nav-link {{ $isModuleActive($menuModule->slug) ? 'active' : '' }}">
                                            <i class="nav-icon bi {{ $menuModule->icon }}"></i>
                                            <p>{{ $menuModule->name }}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                    <li class="nav-header">Sistema</li>
                    @foreach($systemMenuGroups as $group => $items)
                        @php
                            $groupActive = $isSystemGroupActive($items);
                            $groupIcon = $systemGroupIcons[$group] ?? 'bi-folder2-open';
                        @endphp
                        <li class="nav-item {{ $groupActive ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $groupActive ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $groupIcon }}"></i>
                                <p>
                                    {{ $group }}
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @foreach($items as $item)
                                    <li class="nav-item">
                                        <a href="{{ route($item['route']) }}" class="nav-link {{ $isSystemItemActive($item) ? 'active' : '' }}">
                                            <i class="nav-icon bi {{ $item['icon'] }}"></i>
                                            <p>{{ $item['label'] }}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0">@yield('title', 'Painel')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Inicio</a></li>
                            <li class="breadcrumb-item active">@yield('title', 'Painel')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>{{ $appName }}</strong>
        <span class="float-end d-none d-sm-inline">ERP SaaS Turismo Premium</span>
    </footer>
</div>
@stack('scripts')
</body>
</html>
