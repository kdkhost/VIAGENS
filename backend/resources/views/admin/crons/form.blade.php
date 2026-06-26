@extends('layouts.admin')

@section('title', $task->exists ? 'Editar cron' : 'Novo cron')

@section('content')
<x-admin.card title="{{ $task->exists ? 'Editar tarefa interna' : 'Cadastrar tarefa interna' }}" icon="bi-clock-history">
    <form class="js-ajax-form" method="post" action="{{ $action }}">
        @csrf
        @if($method === 'put')
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" id="slug" name="slug" value="{{ old('slug', $task->slug) }}" required>
            </div>
            <div class="col-12 col-lg-8">
                <label class="form-label" for="name">Nome</label>
                <input class="form-control" id="name" name="name" value="{{ old('name', $task->name) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Descricao</label>
                <input class="form-control" id="description" name="description" value="{{ old('description', $task->description) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="command">Comando Artisan</label>
                <input class="form-control" id="command" name="command" value="{{ old('command', $task->command) }}" required placeholder="payments:sync-pending">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label" for="frequency_minutes">Frequencia</label>
                <input class="form-control" id="frequency_minutes" name="frequency_minutes" type="number" min="1" value="{{ old('frequency_minutes', $task->frequency_minutes ?? 5) }}" required>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label" for="timeout_seconds">Timeout</label>
                <input class="form-control" id="timeout_seconds" name="timeout_seconds" type="number" min="10" value="{{ old('timeout_seconds', $task->timeout_seconds ?? 120) }}" required>
            </div>
            <div class="col-12 col-lg-2 d-flex align-items-end">
                <div class="d-grid gap-2 w-100">
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $task->is_active))>
                        <span class="form-check-label">Ativa</span>
                    </label>
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="without_overlap" value="1" @checked(old('without_overlap', $task->without_overlap))>
                        <span class="form-check-label">Sem sobreposicao</span>
                    </label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="parameters_json">Parametros JSON</label>
                <textarea class="form-control" id="parameters_json" name="parameters_json" rows="4">{{ old('parameters_json', $task->parameters ? json_encode($task->parameters, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.crons.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check2 me-1"></i>Salvar tarefa
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
