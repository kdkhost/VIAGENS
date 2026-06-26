@extends('layouts.admin')

@section('title', 'Notificacoes')

@section('content')
@php
    $channelLabels = [
        'email' => 'E-mail',
        'whatsapp' => 'WhatsApp',
        'push' => 'Push',
        'sistema' => 'Sistema',
    ];
    $channelClasses = [
        'email' => 'text-bg-primary',
        'whatsapp' => 'text-bg-success',
        'push' => 'text-bg-info',
        'sistema' => 'text-bg-secondary',
    ];
    $statusClasses = [
        'processado' => 'text-bg-success',
        'enviado' => 'text-bg-success',
        'pendente' => 'text-bg-warning',
        'configuracao_pendente' => 'text-bg-warning',
        'erro' => 'text-bg-danger',
        'falha' => 'text-bg-danger',
    ];
@endphp

<div class="responsive-grid notification-summary-grid mb-3">
    <x-admin.info-box title="Total" value="{{ number_format($summary['total'], 0, ',', '.') }}" icon="bi-bell" />
    <x-admin.info-box title="Nao lidas" value="{{ number_format($summary['unread'], 0, ',', '.') }}" icon="bi-bell-fill" variant="warning" />
    <x-admin.info-box title="Templates" value="{{ number_format($summary['templates'], 0, ',', '.') }}" icon="bi-file-earmark-richtext" variant="info" />
    <x-admin.info-box title="Logs hoje" value="{{ number_format($summary['logs_today'], 0, ',', '.') }}" icon="bi-clock-history" variant="success" />
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-primary" href="{{ route('admin.notifications.templates.create') }}">
        <i class="bi bi-file-earmark-plus me-1"></i>Novo template
    </a>
    <a class="btn btn-outline-success" href="{{ route('admin.notifications.whatsapp.create') }}">
        <i class="bi bi-whatsapp me-1"></i>Teste WhatsApp
    </a>
</div>

<div class="row g-3 align-items-stretch">
    <div class="col-12 col-xl-7">
        <x-admin.card title="Central" icon="bi-inbox" class="h-100">
            <x-slot:tools>
                @if($summary['unread'] > 0)
                    <form class="js-ajax-form" data-reload-on-success="true" method="post" action="{{ route('admin.notifications.read-all') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary" type="submit">
                            <i class="bi bi-check2-all me-1"></i>Marcar todas
                        </button>
                    </form>
                @endif
            </x-slot:tools>
            <div class="notification-feed">
                @forelse($notifications as $notification)
                    <article class="notification-item {{ $notification->read_at ? '' : 'is-unread' }}">
                        <div class="d-flex justify-content-between gap-2 align-items-start">
                            <div class="min-w-0">
                                <strong class="d-block text-break">{{ $notification->title }}</strong>
                                <span class="small text-muted">{{ $notification->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <span class="badge {{ $notification->read_at ? 'text-bg-light' : 'text-bg-warning' }}">
                                {{ $notification->read_at ? 'Lida' : 'Nova' }}
                            </span>
                        </div>
                        <div class="small text-muted mt-2 text-break">{{ $notification->message }}</div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mt-3">
                            <span class="badge text-bg-secondary">{{ ucfirst(str_replace('_', ' ', $notification->category)) }}</span>
                            @if($notification->url)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ $notification->url }}">Abrir</a>
                            @endif
                        </div>
                        @if(! $notification->read_at)
                            <form class="js-ajax-form mt-2" data-reload-on-success="true" method="post" action="{{ route('admin.notifications.read', $notification) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary w-100" type="submit">
                                    <i class="bi bi-check2 me-1"></i>Marcar como lida
                                </button>
                            </form>
                        @endif
                    </article>
                @empty
                    <div class="text-muted">Nenhuma notificacao do sistema.</div>
                @endforelse
            </div>
        </x-admin.card>
    </div>
    <div class="col-12 col-xl-5">
        <x-admin.card title="Categorias" icon="bi-tags" class="h-100">
            <div class="notification-categories">
                @forelse($categories as $category)
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <span class="text-break">{{ ucfirst(str_replace('_', ' ', $category->category)) }}</span>
                        <span class="badge text-bg-light">{{ number_format($category->total, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="text-muted">Nenhuma categoria registrada.</div>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12 col-xl-6">
        <x-admin.card title="Templates cadastrados" icon="bi-files">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $templates->count() }} registros</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Canal</th><th>Template</th><th>Slug</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($templates as $template)
                        <tr>
                            <td data-label="Canal">
                                <span class="badge {{ $channelClasses[$template->channel] ?? 'text-bg-light' }}">{{ $channelLabels[$template->channel] ?? ucfirst($template->channel) }}</span>
                            </td>
                            <td data-label="Template">
                                <strong>{{ $template->name }}</strong>
                                <div class="small text-muted text-break">{{ $template->subject ?: 'Sem assunto' }}</div>
                            </td>
                            <td data-label="Slug"><code>{{ $template->slug }}</code></td>
                            <td data-label="Status">
                                <span class="badge {{ $template->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $template->is_active ? 'Ativo' : 'Inativo' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum template cadastrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-12 col-xl-6">
        <x-admin.card title="Logs de envio" icon="bi-send-check">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $logs->count() }} registros</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Canal</th><th>Destinatario</th><th>Status</th><th>Data</th></tr></thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td data-label="Canal">
                                <span class="badge {{ $channelClasses[$log->channel] ?? 'text-bg-light' }}">{{ $channelLabels[$log->channel] ?? ucfirst($log->channel) }}</span>
                            </td>
                            <td data-label="Destinatario" class="text-break">{{ $log->recipient }}</td>
                            <td data-label="Status">
                                <span class="badge {{ $statusClasses[$log->status] ?? 'text-bg-light' }}">{{ str_replace('_', ' ', $log->status) }}</span>
                            </td>
                            <td data-label="Data">{{ ($log->sent_at ?? $log->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum log registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
