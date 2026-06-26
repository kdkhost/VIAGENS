@php
    $customer = auth('customer')->user();
    $appName = \App\Models\Setting::valueFor('general', 'app_name', config('app.name'));
    $appLogo = \App\Models\Setting::valueFor('general', 'logo');
    $appFavicon = \App\Models\Setting::valueFor('general', 'favicon');
@endphp
<!doctype html>
<html lang="pt-BR" data-bs-theme="{{ $customer?->preferred_theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="/manifest.webmanifest">
    @if($appFavicon)
        <link rel="icon" href="{{ asset('storage/' . $appFavicon) }}">
    @endif
    <title>@yield('title', 'Area do cliente') - {{ $appName }}</title>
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
                    <a href="{{ route('client.dashboard') }}" class="nav-link">Dashboard</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <button
                        class="btn btn-outline-secondary btn-sm"
                        data-theme-toggle
                        data-theme-url="{{ route('client.theme.update') }}"
                        type="button"
                        title="Alternar tema"
                        aria-label="Alternar tema"
                        aria-pressed="{{ ($customer?->preferred_theme ?? 'light') === 'dark' ? 'true' : 'false' }}"
                    >
                        <i class="bi {{ ($customer?->preferred_theme ?? 'light') === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}" aria-hidden="true"></i>
                    </button>
                </li>
                <!-- Notification Bell -->
                <li class="nav-item dropdown" id="client-notifications-dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#" title="Notificações" id="notification-bell-btn">
                        <i class="bi bi-bell"></i>
                        <span class="navbar-badge badge text-bg-warning d-none" id="notification-badge">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end" style="min-width: 320px; max-width: 380px;">
                        <span class="dropdown-item dropdown-header">Central de notificações</span>
                        <div class="dropdown-divider"></div>
                        <div id="notifications-list-container" style="max-height: 320px; overflow-y: auto;">
                            <span class="dropdown-item text-muted text-center py-3">Carregando...</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer text-teal" id="mark-all-read-btn">Marcar todas como lidas</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
                        <span class="d-none d-md-inline">{{ $customer?->name }}</span>
                        <i class="bi bi-person-circle"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form method="post" action="{{ route('client.logout') }}">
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
            <a href="{{ route('client.dashboard') }}" class="brand-link">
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
                        <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-header">Minhas Viagens</li>
                    <li class="nav-item">
                        <a href="{{ route('client.reservations.index') }}" class="nav-link {{ request()->routeIs('client.reservations.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-suitcase-lg"></i>
                            <p>Minhas Reservas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.quotes.index') }}" class="nav-link {{ request()->routeIs('client.quotes.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>Meus Orçamentos</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.payments.index') }}" class="nav-link {{ request()->routeIs('client.payments.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-cash-coin"></i>
                            <p>Pagamentos</p>
                        </a>
                    </li>
                    <li class="nav-header">Minha Conta</li>
                    <li class="nav-item">
                        <a href="{{ route('client.profile.edit') }}" class="nav-link {{ request()->routeIs('client.profile.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person"></i>
                            <p>Meu Perfil</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>


    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0">@yield('title', 'Area do cliente')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Inicio</a></li>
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
        <span class="float-end d-none d-sm-inline">Area do Cliente</span>
    </footer>
</div>
</body>
</html>
