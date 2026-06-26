@extends('layouts.admin')

@section('title', 'Analytics')

@section('content')
@php
    $cards = [
        ['Visitas', $stats['visitas'], 'bi-eye', 'Eventos de visita capturados'],
        ['Conversoes', $stats['conversoes'], 'bi-bullseye', 'Acoes de conversao'],
        ['Leads', $stats['leads'], 'bi-funnel', 'Orcamentos recebidos'],
        ['Clientes', $stats['clientes'], 'bi-people', 'Base ativa'],
        ['Reservas', $stats['reservas'], 'bi-suitcase2', 'Reservas registradas'],
        ['Ticket medio', 'R$ '.number_format((float) $stats['ticket_medio'], 2, ',', '.'), 'bi-cash-stack', 'Media por pagamento'],
    ];
@endphp
<div class="responsive-grid metrics-grid">
    @foreach($cards as [$label, $value, $icon, $hint])
        <x-admin.info-box :title="$label" :value="$value" :icon="$icon" description="{{ $hint }}" />
    @endforeach
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-4">
        <x-admin.card title="Receita por metodo" icon="bi-pie-chart" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">Graphify</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="analyticsRevenueChart" data-labels='@json($revenueByMethod->pluck("method"))' data-values='@json($revenueByMethod->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Funil de orcamentos" icon="bi-funnel" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-primary">{{ $quoteFunnel->sum('total') }}</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="analyticsFunnelChart" data-labels='@json($quoteFunnel->pluck("status"))' data-values='@json($quoteFunnel->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Origem dos acessos" icon="bi-diagram-3" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $eventsBySource->sum('total') }}</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="analyticsSourceChart" data-labels='@json($eventsBySource->pluck("source"))' data-values='@json($eventsBySource->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-6">
        <x-admin.card title="Eventos por tipo" icon="bi-bullseye" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">Conversao</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-md">
                <canvas id="analyticsEventTypeChart" data-labels='@json($eventsByType->pluck("event"))' data-values='@json($eventsByType->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-6">
        <x-admin.card title="Campanhas" icon="bi-megaphone" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">ROI</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-md">
                <canvas id="analyticsCampaignChart" data-labels='@json($eventsByCampaign->pluck("campaign"))' data-values='@json($eventsByCampaign->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
</div>

<x-admin.card title="Eventos recentes" icon="bi-activity" class="mt-3">
    <x-slot:tools>
        <span class="badge text-bg-light">Chart.js + eventos internos</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead><tr><th>Evento</th><th>Origem</th><th>Campanha</th><th>Valor</th><th>Quando</th></tr></thead>
            <tbody>
            @forelse($events as $event)
                <tr>
                    <td data-label="Evento">{{ $event->event }}</td>
                    <td data-label="Origem">{{ $event->source ?: '-' }}</td>
                    <td data-label="Campanha">{{ $event->campaign ?: '-' }}</td>
                    <td data-label="Valor">{{ $event->value ? 'R$ '.number_format((float) $event->value, 2, ',', '.') : '-' }}</td>
                    <td data-label="Quando">{{ $event->created_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Nenhum evento de analytics cadastrado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
