@extends('layouts.admin')

@section('title', 'Dashboard Executivo')

@section('content')
@php
    $cards = [
        ['Clientes', $stats['clientes'], 'bi-people', 'Clientes ativos'],
        ['Leads', $stats['leads'], 'bi-funnel', 'Oportunidades abertas'],
        ['Receita', 'R$ '.number_format($stats['receita'], 2, ',', '.'), 'bi-cash-coin', 'Receita recebida'],
        ['Eventos', $stats['eventos'], 'bi-calendar-event', 'Proximos compromissos'],
        ['WAF', $stats['waf'], 'bi-shield-check', 'Bloqueios hoje'],
        ['Conversoes', $stats['conversoes'], 'bi-graph-up-arrow', 'Eventos de conversao'],
    ];
@endphp
<div class="row g-3">
    @foreach($cards as [$label, $value, $icon, $hint])
        <div class="col-md-6 col-xl-4">
            <x-admin.info-box :title="$label" :value="$value" :icon="$icon" description="{{ $hint }}" />
        </div>
    @endforeach
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-8">
        <x-admin.card title="Receita por modulo" icon="bi-bar-chart-line" class="chart-card">
            <x-slot:tools>
                <span class="badge text-bg-light">Graphify Chart.js</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-lg">
                <canvas id="salesChart" data-labels='@json($salesByModule->pluck("module_slug"))' data-values='@json($salesByModule->pluck("receita"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Agenda proxima" icon="bi-calendar-event" class="h-100">
            <div class="list-group list-group-flush">
                @forelse($upcomingEvents as $event)
                    <div class="list-group-item px-0 bg-transparent">
                        <div class="fw-semibold">{{ $event->title }}</div>
                        <div class="small text-muted">{{ $event->starts_at?->format('d/m/Y H:i') }} - {{ $event->source?->name }}</div>
                    </div>
                @empty
                    <div class="text-muted">Nenhum evento futuro.</div>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-4">
        <x-admin.card title="Funil de orcamentos" icon="bi-funnel" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-primary">{{ $quoteFunnel->sum('total') }}</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="dashboardFunnelChart" data-labels='@json($quoteFunnel->pluck("status"))' data-values='@json($quoteFunnel->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Pagamentos por status" icon="bi-cash-coin" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">R$</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="dashboardPaymentsChart" data-labels='@json($paymentsByStatus->pluck("status"))' data-values='@json($paymentsByStatus->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Origem dos acessos" icon="bi-diagram-3" class="chart-card h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">Eventos</span>
            </x-slot:tools>
            <div class="chart-shell chart-shell-sm">
                <canvas id="dashboardTrafficChart" data-labels='@json($trafficSources->pluck("source"))' data-values='@json($trafficSources->pluck("total"))'></canvas>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
