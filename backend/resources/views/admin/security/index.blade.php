@extends('layouts.admin')

@section('title', 'Seguranca e WAF')

@section('content')
<div class="row g-3">
    <div class="col-xl-7">
        <x-admin.card title="Eventos WAF" icon="bi-shield-lock" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $events->count() }} eventos</span>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.security.waf.create') }}">
                    <i class="bi bi-shield-plus me-1"></i>Nova regra
                </a>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Risco</th><th>IP</th><th>Rota</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td data-label="Risco">{{ $event->risk }}</td>
                            <td data-label="IP">{{ $event->ip_address }}</td>
                            <td data-label="Rota" class="text-break">{{ $event->path }}</td>
                            <td data-label="Quando">{{ $event->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum bloqueio registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-5">
        <x-admin.card title="Historico de acesso" icon="bi-person-check" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $accessLogs->count() }} registros</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>E-mail</th><th>IP</th><th>Status</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($accessLogs as $log)
                        <tr>
                            <td data-label="E-mail" class="text-break">{{ $log->email }}</td>
                            <td data-label="IP">{{ $log->ip_address }}</td>
                            <td data-label="Status">{{ $log->successful ? 'Sucesso' : 'Falha' }}</td>
                            <td data-label="Quando">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum acesso registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<x-admin.card title="Regras WAF" icon="bi-shield-check" class="mt-3">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $rules->count() }} regras</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead><tr><th>Nome</th><th>Tipo</th><th>Acao</th><th>Score</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($rules as $rule)
                <tr>
                    <td data-label="Nome">{{ $rule->name }}</td>
                    <td data-label="Tipo">{{ $rule->type }}</td>
                    <td data-label="Acao">{{ $rule->action }}</td>
                    <td data-label="Score">{{ $rule->score }}</td>
                    <td data-label="Status">
                        <span class="badge {{ $rule->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $rule->is_active ? 'Ativa' : 'Inativa' }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Nenhuma regra WAF cadastrada.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
