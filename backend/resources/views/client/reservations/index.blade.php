@extends('layouts.client')

@section('title', 'Minhas Reservas')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <div class="premium-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1"><i class="bi bi-suitcase-lg text-primary me-2"></i>Minhas Reservas</h2>
                    <p class="text-muted mb-0">Todas as suas viagens reservadas com a Role Carioca.</p>
                </div>
                <span class="badge text-bg-primary fs-6 px-3">{{ $reservations->count() }} reserva(s)</span>
            </div>

            @if($reservations->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-suitcase text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Você ainda não possui reservas. <a href="{{ route('client.dashboard') }}">Voltar ao Dashboard</a></p>
                </div>
            @else
                <div class="row g-3">
                    @foreach($reservations as $reservation)
                        @php
                            $statusColor = match($reservation->status) {
                                'confirmada' => 'success',
                                'pendente'   => 'warning',
                                'cancelada'  => 'danger',
                                'concluida'  => 'info',
                                default      => 'secondary',
                            };
                            $pct = $reservation->gross_amount > 0
                                ? min(100, round(($reservation->paid_amount / $reservation->gross_amount) * 100))
                                : 0;
                        @endphp
                        <div class="col-lg-6">
                            <div class="premium-card p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h3 class="h6 fw-bold mb-1">{{ $reservation->title }}</h3>
                                        <small class="text-muted">Cód: <strong>{{ $reservation->code }}</strong></small>
                                    </div>
                                    <span class="badge text-bg-{{ $statusColor }}">{{ ucfirst($reservation->status) }}</span>
                                </div>

                                <div class="row g-2 mb-3 small text-muted">
                                    <div class="col-6">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Saída: <strong class="text-body">{{ $reservation->starts_on?->format('d/m/Y') ?? '-' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        Retorno: <strong class="text-body">{{ $reservation->ends_on?->format('d/m/Y') ?? '-' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-people me-1"></i>
                                        Viajantes: <strong class="text-body">{{ $reservation->travelers }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-credit-card me-1"></i>
                                        Pagamentos: <strong class="text-body">{{ $reservation->payments->count() }}</strong>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted">Pago: <strong class="text-body">R$ {{ number_format($reservation->paid_amount, 2, ',', '.') }}</strong></span>
                                        <span class="text-muted">Total: <strong class="text-body">R$ {{ number_format($reservation->gross_amount, 2, ',', '.') }}</strong></span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $pct }}% pago</small>
                                </div>

                                <a href="{{ route('client.reservations.show', $reservation) }}" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-eye me-1"></i>Ver detalhes
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
