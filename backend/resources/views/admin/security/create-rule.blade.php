@extends('layouts.admin')

@section('title', 'Nova regra WAF')

@section('content')
<x-admin.card title="Nova regra WAF" icon="bi-shield-plus">
    <form class="js-ajax-form" method="post" action="{{ route('admin.security.waf.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="name">Nome</label>
                <input class="form-control" id="name" name="name" required>
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="type">Tipo</label>
                <input class="form-control" id="type" name="type" required>
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="action">Acao</label>
                <select class="form-select" id="action" name="action">
                    <option value="block">Bloquear</option>
                    <option value="log">Registrar</option>
                </select>
            </div>
            <div class="col-12 col-lg-9">
                <label class="form-label" for="pattern">Padrao regex</label>
                <input class="form-control" id="pattern" name="pattern" required>
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="score">Score</label>
                <input class="form-control" id="score" name="score" type="number" min="1" max="100" value="50">
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.security.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-shield-plus me-1"></i>Salvar regra
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
