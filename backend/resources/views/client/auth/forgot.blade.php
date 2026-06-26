@extends('layouts.auth')

@section('content')
<div class="row g-0 min-vh-100">
    <section class="col-lg-7 login-media d-none d-lg-flex align-items-end p-5 text-white">
        <div class="pb-5">
            <span class="badge text-bg-warning mb-3">Recuperacao</span>
            <h1 class="display-5 fw-bold mb-3">Recupere seu acesso</h1>
            <p class="lead mb-0">Geramos um link temporario para redefinir a senha do portal do cliente.</p>
        </div>
    </section>
    <section class="col-lg-5 login-panel d-flex align-items-center bg-body">
        <div class="w-100 px-4 px-xl-5">
            <div class="premium-card p-4 p-xl-5">
                <h2 class="fw-bold mb-1">Recuperar senha</h2>
                <p class="text-muted">Informe o e-mail cadastrado.</p>
                <form class="js-ajax-form" method="post" action="{{ route('client.password.email') }}">
                    @csrf
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control form-control-lg mb-3" id="email" name="email" type="email" required autofocus>
                    <button class="btn btn-primary btn-lg w-100" type="submit">
                        <i class="bi bi-envelope-check me-2"></i>Gerar link
                    </button>
                </form>
                <div class="alert alert-info mt-4 mb-0">
                    Em ambiente local, o link aparece no retorno AJAX para facilitar testes.
                </div>
                <a class="d-inline-block mt-4" href="{{ route('client.login') }}">Voltar ao login</a>
            </div>
        </div>
    </section>
</div>
@endsection
