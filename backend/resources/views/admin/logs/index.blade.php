@extends('layouts.admin')

@section('title', 'Logs e Auditoria')

@section('content')
<div class="row g-3">
    <div class="col-xl-6">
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
                            <td data-label="E-mail">{{ $log->email ?: '-' }}</td>
                            <td data-label="IP">{{ $log->ip_address ?: '-' }}</td>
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
    <div class="col-xl-6">
        <x-admin.card title="Eventos WAF" icon="bi-shield-lock" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $wafEvents->count() }} eventos</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Risco</th><th>IP</th><th>Rota</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($wafEvents as $event)
                        <tr>
                            <td data-label="Risco">{{ $event->risk }}</td>
                            <td data-label="IP">{{ $event->ip_address }}</td>
                            <td data-label="Rota">{{ \Illuminate\Support\Str::limit($event->path, 32) }}</td>
                            <td data-label="Quando">{{ $event->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum evento WAF registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-6">
        <x-admin.card title="Auditoria de dados" icon="bi-clipboard-data" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $audits->count() }} eventos</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Acao</th><th>Entidade</th><th>IP</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($audits as $audit)
                        <tr>
                            <td data-label="Acao">{{ $audit->action }}</td>
                            <td data-label="Entidade">{{ class_basename((string) $audit->auditable_type) }} #{{ $audit->auditable_id }}</td>
                            <td data-label="IP">{{ $audit->ip_address ?: '-' }}</td>
                            <td data-label="Quando">{{ $audit->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhuma auditoria registrada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-6">
        <x-admin.card title="Changelog interno" icon="bi-clock-history" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $changelog->count() }} versoes</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Versao</th><th>Categoria</th><th>Titulo</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($changelog as $entry)
                        <tr>
                            <td data-label="Versao">{{ $entry->version }}</td>
                            <td data-label="Categoria">{{ $entry->category }}</td>
                            <td data-label="Titulo">{{ $entry->title }}</td>
                            <td data-label="Quando">{{ $entry->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum changelog interno.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<x-admin.card title="Webhooks e integracoes" icon="bi-plug" class="mt-3">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $webhooks->count() }} registros</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead><tr><th>Provedor</th><th>Evento</th><th>ID externo</th><th>Status</th><th>Quando</th></tr></thead>
            <tbody>
            @forelse($webhooks as $log)
                <tr>
                    <td data-label="Provedor">{{ $log->provider }}</td>
                    <td data-label="Evento">{{ $log->event_type ?: '-' }}</td>
                    <td data-label="ID externo">{{ $log->external_id ?: '-' }}</td>
                    <td data-label="Status">{{ $log->status }}</td>
                    <td data-label="Quando">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Nenhum webhook registrado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
