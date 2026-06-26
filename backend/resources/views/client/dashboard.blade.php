@extends('layouts.client')

@section('title', 'Minha area')

@section('content')
@php($customer = auth('customer')->user())
<div class="row g-3">
    <div class="col-lg-4">
        <div class="premium-card p-4 h-100">
            <span class="badge text-bg-success mb-3">Cliente ativo</span>
            <h1 class="h3 fw-bold">{{ $customer->name }}</h1>
            <p class="text-muted mb-2">{{ $customer->email }}</p>
            <p class="text-muted mb-0">{{ $customer->whatsapp ?: $customer->phone }}</p>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-4"><div class="premium-card metric-card p-4"><div class="text-muted">Reservas</div><div class="fs-2 fw-bold">{{ $reservations->count() }}</div></div></div>
            <div class="col-md-4"><div class="premium-card metric-card p-4"><div class="text-muted">Orcamentos</div><div class="fs-2 fw-bold">{{ $quotes->count() }}</div></div></div>
            <div class="col-md-4"><div class="premium-card metric-card p-4"><div class="text-muted">Ultimo acesso</div><div class="fs-6 fw-bold">{{ $customer->last_login_at?->format('d/m/Y H:i') ?: '-' }}</div></div></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-7">
        <div class="premium-card p-4">
            <h2 class="h5 mb-3">Minhas reservas</h2>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Codigo</th><th>Viagem</th><th>Periodo</th><th>Status</th><th class="text-end">Valor</th></tr></thead>
                    <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->code }}</td>
                            <td class="fw-semibold">{{ $reservation->title }}</td>
                            <td>{{ $reservation->starts_on?->format('d/m/Y') }} - {{ $reservation->ends_on?->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-light">{{ $reservation->status }}</span></td>
                            <td class="text-end">R$ {{ number_format((float) $reservation->gross_amount, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nenhuma reserva cadastrada ainda.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="premium-card p-4">
            <h2 class="h5 mb-3">Solicitacoes de orcamento</h2>
            <div class="list-group list-group-flush">
                @forelse($quotes as $quote)
                    <div class="list-group-item px-0 bg-transparent">
                        <div class="d-flex justify-content-between gap-3">
                            <strong>{{ $quote->protocol }}</strong>
                            <span class="badge text-bg-info">{{ $quote->status }}</span>
                        </div>
                        <div>{{ $quote->destination }}</div>
                        <div class="small text-muted">{{ $quote->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                @empty
                    <div class="text-muted">Voce ainda nao possui orcamentos.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
