@extends('layouts.auth')

@section('content')
<div class="row g-0 min-vh-100">
    <section class="col-lg-7 login-media d-none d-lg-flex align-items-end p-5 text-white">
        <div class="pb-5">
            <span class="badge text-bg-warning mb-3">Agencia + Operadora</span>
            <h1 class="display-5 fw-bold mb-3">Role Carioca Viagens</h1>
            <p class="lead mb-0">Operacao turistica, vendas, financeiro, atendimento e analytics em uma plataforma premium.</p>
        </div>
    </section>
    <section class="col-lg-5 login-panel d-flex align-items-center bg-body">
        <div class="w-100 px-4 px-xl-5">
            <div class="premium-card p-4 p-xl-5">
                <div class="mb-4">
                    <span class="text-muted">{{ $greeting }}</span>
                    <h2 class="fw-bold mb-1">Acesse o painel</h2>
                    <p class="text-muted mb-0">Entre com seu usuario administrativo.</p>
                </div>
                <form class="js-ajax-form" method="post" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control form-control-lg" id="email" name="email" type="email" autocomplete="email" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Senha</label>
                        <input class="form-control form-control-lg" id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label" for="captcha">Captcha: {{ $captchaQuestion }}</label>
                            <input class="form-control" id="captcha" name="captcha" inputmode="numeric" required>
                        </div>
                        <div class="col-md-5 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                                <label class="form-check-label" for="remember">Lembrar</label>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                    </button>
                </form>
                <div class="alert alert-info mt-4 mb-0">
                    <strong>Primeiro acesso:</strong> admin@rolecarioca.local / Admin@12345
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
