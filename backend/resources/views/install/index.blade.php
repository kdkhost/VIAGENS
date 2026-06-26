<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Instalador - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
<main class="container py-5">
    <div class="premium-card p-4 p-lg-5 mx-auto" style="max-width: 760px">
        <span class="badge text-bg-primary mb-3">Instalador automatico</span>
        <h1 class="fw-bold">Role Carioca Viagens ERP</h1>
        <p class="text-muted">Execute migrations, seeders, storage link e limpeza de cache para ambiente local ou cPanel.</p>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="border rounded p-3"><strong>PHP</strong><div>{{ $php }}</div></div></div>
            <div class="col-md-4"><div class="border rounded p-3"><strong>Banco</strong><div>{{ $database }}</div></div></div>
            <div class="col-md-4"><div class="border rounded p-3"><strong>Status</strong><div>{{ $installed ? 'Instalado' : 'Pendente' }}</div></div></div>
        </div>
        <form class="js-ajax-form" method="post" action="{{ route('install.run') }}">
            @csrf
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="confirm" value="1" id="confirm" required>
                <label class="form-check-label" for="confirm">Confirmo a execucao do instalador.</label>
            </div>
            <button class="btn btn-primary btn-lg"><i class="bi bi-gear-wide-connected me-2"></i>Executar instalacao</button>
        </form>
    </div>
</main>
</body>
</html>
