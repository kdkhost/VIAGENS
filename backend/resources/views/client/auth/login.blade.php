@extends('layouts.auth')

@section('content')
<div class="row g-0 min-vh-100">
    <section class="col-lg-7 login-media d-none d-lg-flex align-items-end p-5 text-white">
        <div class="pb-5">
            <span class="badge text-bg-warning mb-3">Area do cliente</span>
            <h1 class="display-5 fw-bold mb-3">Suas viagens em um so lugar</h1>
            <p class="lead mb-0">Acompanhe reservas, propostas, pagamentos e atendimento da Role Carioca Viagens.</p>
        </div>
    </section>
    <section class="col-lg-5 login-panel d-flex align-items-center bg-body">
        <div class="w-100 px-4 px-xl-5">
            <div class="premium-card p-4 p-xl-5">
                <h2 class="fw-bold mb-1">Login do cliente</h2>
                <p class="text-muted">Entre com seu e-mail cadastrado.</p>
                <form class="js-ajax-form" method="post" action="{{ route('client.login.store') }}">
                    @csrf
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control form-control-lg mb-3" id="email" name="email" type="email" autocomplete="email" required autofocus>
                    <label class="form-label" for="password">Senha</label>
                    <input class="form-control form-control-lg mb-3" id="password" name="password" type="password" autocomplete="current-password" required>
                    <div class="form-check mb-3">
                        <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                        <label class="form-check-label" for="remember">Manter conectado</label>
                    </div>
                    <button class="btn btn-primary btn-lg w-100" type="submit">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                    </button>
                </form>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('client.register') }}">Criar cadastro</a>
                    <a href="{{ route('client.password.request') }}">Recuperar senha</a>
                </div>
                <a class="d-inline-block mt-3" href="{{ route('login') }}">Painel administrativo</a>
                <div class="alert alert-info mt-4 mb-0">
                    <strong>Conta demo:</strong> mariana@example.com / Cliente@12345
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
