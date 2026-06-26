@extends('layouts.client')

@section('title', 'Reserva ' . $reservation->code)

@section('content')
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
    $remaining = max(0, $reservation->gross_amount - $reservation->paid_amount);
@endphp

<div class="mb-3">
    <a href="{{ route('client.reservations.index') }}" class="text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Voltar para Reservas
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="premium-card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">{{ $reservation->title }}</h2>
                    <span class="text-muted small">Código: <strong>{{ $reservation->code }}</strong></span>
                </div>
                <span class="badge text-bg-{{ $statusColor }} fs-6 px-3">{{ ucfirst($reservation->status) }}</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Data de saída</small>
                        <strong>{{ $reservation->starts_on?->format('d/m/Y') ?? '-' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Data de retorno</small>
                        <strong>{{ $reservation->ends_on?->format('d/m/Y') ?? '-' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Viajantes</small>
                        <strong>{{ $reservation->travelers }} pessoa(s)</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Duração</small>
                        @if($reservation->starts_on && $reservation->ends_on)
                            <strong>{{ $reservation->starts_on->diffInDays($reservation->ends_on) }} dias</strong>
                        @else
                            <strong>-</strong>
                        @endif
                    </div>
                </div>
            </div>

            <h3 class="h6 fw-bold mb-3">Histórico de Pagamentos</h3>
            @if($reservation->payments->isEmpty())
                <p class="text-muted">Nenhum pagamento registrado ainda.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Referência</th>
                                <th>Método</th>
                                <th>Gateway</th>
                                <th>Status</th>
                                <th class="text-end">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservation->payments as $payment)
                                @php
                                    $payColor = match($payment->status) {
                                        'approved', 'paid' => 'success',
                                        'pending', 'in_process' => 'warning',
                                        'failed', 'canceled', 'overdue' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td><small class="text-muted">{{ $payment->external_reference }}</small></td>
                                    <td><span class="badge text-bg-light">{{ strtoupper($payment->method) }}</span></td>
                                    <td>{{ $payment->gateway }}</td>
                                    <td><span class="badge text-bg-{{ $payColor }}">{{ $payment->status }}</span></td>
                                    <td class="text-end fw-bold">R$ {{ number_format($payment->amount, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="premium-card p-4 mb-3">
            <h3 class="h6 fw-bold mb-3">Resumo Financeiro</h3>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Valor total</span>
                <strong>R$ {{ number_format($reservation->gross_amount, 2, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Valor pago</span>
                <strong class="text-success">R$ {{ number_format($reservation->paid_amount, 2, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Saldo restante</span>
                <strong class="{{ $remaining > 0 ? 'text-warning' : 'text-success' }}">R$ {{ number_format($remaining, 2, ',', '.') }}</strong>
            </div>
            <div class="progress mb-2" style="height: 8px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pct }}%"></div>
            </div>
            <small class="text-muted">{{ $pct }}% do valor total pago</small>
        </div>

        <div class="premium-card p-4">
            <h3 class="h6 fw-bold mb-3">Precisa de ajuda?</h3>
            <p class="text-muted small">Entre em contato com nossa equipe para tirar dúvidas sobre sua reserva.</p>
            <a href="https://wa.me/552199990000" target="_blank" class="btn btn-outline-success w-100 btn-sm">
                <i class="bi bi-whatsapp me-2"></i>Falar no WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
