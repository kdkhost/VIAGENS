@extends('layouts.admin')

@section('title', 'Nova liberacao')

@section('content')
<x-admin.card title="Liberar IP ou dispositivo" icon="bi-unlock">
    <form class="js-ajax-form" method="post" action="{{ route('admin.maintenance.rules.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="type">Tipo</label>
                <select class="form-select" id="type" name="type" required>
                    <option value="ip">IP</option>
                    <option value="device">Dispositivo</option>
                </select>
            </div>
            <div class="col-12 col-lg-8">
                <label class="form-label" for="value">Valor</label>
                <input class="form-control" id="value" name="value" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="label">Identificacao</label>
                <input class="form-control" id="label" name="label">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="expires_at">Expira em</label>
                <input class="form-control" id="expires_at" name="expires_at" data-mask="datetime">
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.maintenance.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-unlock me-1"></i>Cadastrar liberacao
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
