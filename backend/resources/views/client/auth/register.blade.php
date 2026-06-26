@extends('layouts.auth')

@section('content')
<div class="row g-0 min-vh-100">
    <section class="col-lg-7 login-media d-none d-lg-flex align-items-end p-5 text-white">
        <div class="pb-5">
            <span class="badge text-bg-warning mb-3">Cadastro</span>
            <h1 class="display-5 fw-bold mb-3">Comece sua experiencia</h1>
            <p class="lead mb-0">Crie sua conta para receber propostas, vouchers e notificacoes personalizadas.</p>
        </div>
    </section>
    <section class="col-lg-5 login-panel d-flex align-items-center bg-body">
        <div class="w-100 px-4 px-xl-5">
            <div class="premium-card p-4 p-xl-5">
                <h2 class="fw-bold mb-1">Cadastro do cliente</h2>
                <p class="text-muted">Preencha os dados principais.</p>
                <form class="js-ajax-form" method="post" action="{{ route('client.register.store') }}">
                    @csrf
                    <label class="form-label" for="name">Nome completo</label>
                    <input class="form-control mb-3" id="name" name="name" required>
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control mb-3" id="email" name="email" type="email" required>
                    <label class="form-label" for="document">CPF/CNPJ</label>
                    <input class="form-control mb-3" id="document" name="document" data-mask="document">
                    <label class="form-label" for="whatsapp">WhatsApp</label>
                    <input class="form-control mb-3" id="whatsapp" name="whatsapp" data-mask="whatsapp" required>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="password">Senha</label>
                            <input class="form-control" id="password" name="password" type="password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirmar senha</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">
                        <i class="bi bi-person-plus me-2"></i>Criar conta
                    </button>
                </form>
                <a class="d-inline-block mt-4" href="{{ route('client.login') }}">Ja tenho cadastro</a>
            </div>
        </div>
    </section>
</div>
@endsection
