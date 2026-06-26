@extends('layouts.auth')

@section('content')
<div class="row g-0 min-vh-100">
    <section class="col-lg-7 login-media d-none d-lg-flex align-items-end p-5 text-white">
        <div class="pb-5">
            <span class="badge text-bg-warning mb-3">Nova senha</span>
            <h1 class="display-5 fw-bold mb-3">Defina uma senha segura</h1>
            <p class="lead mb-0">Use letras, numeros e caracteres especiais para proteger sua conta.</p>
        </div>
    </section>
    <section class="col-lg-5 login-panel d-flex align-items-center bg-body">
        <div class="w-100 px-4 px-xl-5">
            <div class="premium-card p-4 p-xl-5">
                <h2 class="fw-bold mb-1">Redefinir senha</h2>
                <p class="text-muted">Preencha a nova senha do portal.</p>
                <form class="js-ajax-form" method="post" action="{{ route('client.password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control mb-3" id="email" name="email" type="email" value="{{ $email }}" required>
                    <label class="form-label" for="password">Nova senha</label>
                    <input class="form-control mb-3" id="password" name="password" type="password" required>
                    <label class="form-label" for="password_confirmation">Confirmar senha</label>
                    <input class="form-control mb-3" id="password_confirmation" name="password_confirmation" type="password" required>
                    <button class="btn btn-primary btn-lg w-100" type="submit">
                        <i class="bi bi-shield-check me-2"></i>Alterar senha
                    </button>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
