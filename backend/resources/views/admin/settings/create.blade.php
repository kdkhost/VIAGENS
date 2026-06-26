@extends('layouts.admin')

@section('title', 'Nova configuracao')

@section('content')
<x-admin.card title="Nova configuracao" icon="bi-sliders">
    <form class="js-ajax-form" method="post" action="{{ route('admin.settings.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="group">Grupo</label>
                <input class="form-control" id="group" name="group" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="key">Chave</label>
                <input class="form-control" id="key" name="key" required>
            </div>
            <div class="col-12 col-lg-8">
                <label class="form-label" for="value">Valor</label>
                <input class="form-control" id="value" name="value">
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="type">Tipo</label>
                <select class="form-select" id="type" name="type">
                    <option value="string">Texto</option>
                    <option value="color">Cor</option>
                    <option value="boolean">Booleano</option>
                    <option value="datetime">Data/hora</option>
                </select>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_public" value="1" id="is_public">
                    <label class="form-check-label" for="is_public">Publica</label>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.settings.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-save me-1"></i>Salvar configuracao
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
