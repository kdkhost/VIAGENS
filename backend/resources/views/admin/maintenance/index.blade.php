@extends('layouts.admin')

@section('title', 'Manutencao')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <x-admin.info-box title="Status" value="{{ filter_var($enabled, FILTER_VALIDATE_BOOL) ? 'Ativa' : 'Inativa' }}" icon="bi-cone-striped" variant="{{ filter_var($enabled, FILTER_VALIDATE_BOOL) ? 'warning' : 'success' }}" description="Pagina de manutencao" />
    </div>
    <div class="col-md-4">
        <x-admin.info-box title="Liberacoes" value="{{ $rules->count() }}" icon="bi-unlock" variant="info" description="IPs e dispositivos" />
    </div>
    <div class="col-md-4">
        <x-admin.info-box title="Retorno" value="{{ $releaseAt ?: '-' }}" icon="bi-clock-history" variant="primary" description="Liberacao automatica" />
    </div>
</div>

<div class="d-flex flex-wrap gap-2 my-3">
    <a class="btn btn-primary" href="{{ route('admin.maintenance.edit') }}">
        <i class="bi bi-pencil-square me-1"></i>Editar manutencao
    </a>
    <a class="btn btn-outline-primary" href="{{ route('admin.maintenance.rules.create') }}">
        <i class="bi bi-unlock me-1"></i>Nova liberacao
    </a>
</div>

<x-admin.card title="Regras cadastradas" icon="bi-list-check">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $rules->count() }} liberacoes</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead><tr><th>Tipo</th><th>Valor</th><th>Identificacao</th><th>Expira</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($rules as $rule)
                <tr>
                    <td data-label="Tipo">{{ $rule->type }}</td>
                    <td data-label="Valor"><code>{{ $rule->value }}</code></td>
                    <td data-label="Identificacao">{{ $rule->label ?: '-' }}</td>
                    <td data-label="Expira">{{ $rule->expires_at?->format('d/m/Y H:i') ?: 'Sem expiracao' }}</td>
                    <td data-label="Status">
                        <span class="badge {{ $rule->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $rule->is_active ? 'Ativa' : 'Inativa' }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Nenhuma liberacao cadastrada.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
