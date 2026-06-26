@extends('layouts.admin')

@section('title', 'Editar manutencao')

@section('content')
<x-admin.card title="Status da manutencao" icon="bi-cone-striped">
    <form class="js-ajax-form" method="post" action="{{ route('admin.maintenance.update') }}">
        @csrf

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" name="enabled" value="1" id="enabled" @checked(filter_var($enabled, FILTER_VALIDATE_BOOL))>
            <label class="form-check-label" for="enabled">Ativar pagina de manutencao</label>
        </div>
        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="release_at">Liberacao automatica</label>
                <input class="form-control" id="release_at" name="release_at" value="{{ $releaseAt }}" data-mask="datetime">
            </div>
            <div class="col-12">
                <label class="form-label" for="message">Mensagem publica</label>
                <textarea class="form-control" id="message" name="message" rows="5">{{ $message }}</textarea>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.maintenance.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-save me-1"></i>Salvar manutencao
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
