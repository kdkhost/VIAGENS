@extends('layouts.client')

@section('title', 'Pagamentos')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <div class="premium-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1"><i class="bi bi-cash-coin text-primary me-2"></i>Meus Pagamentos</h2>
                    <p class="text-muted mb-0">Histórico de todas as transações financeiras da sua conta.</p>
                </div>
                <span class="badge text-bg-primary fs-6 px-3">{{ $payments->count() }} transação(ões)</span>
            </div>

            @if($payments->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-credit-card text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Nenhum pagamento registrado ainda.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Referência</th>
                                <th>Reserva</th>
                                <th>Gateway</th>
                                <th>Método</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th class="text-end">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                @php
                                    $pColor = match($payment->status) {
                                        'approved', 'paid' => 'success',
                                        'pending', 'in_process', 'configuration_required' => 'warning',
                                        'failed', 'canceled', 'overdue' => 'danger',
                                        default => 'secondary',
                                    };
                                    $pLabel = match($payment->status) {
                                        'approved', 'paid'          => 'Aprovado',
                                        'pending'                   => 'Pendente',
                                        'in_process'                => 'Processando',
                                        'configuration_required'    => 'Config. necessária',
                                        'failed'                    => 'Falhou',
                                        'canceled', 'cancelled'     => 'Cancelado',
                                        'overdue'                   => 'Vencido',
                                        default                     => ucfirst($payment->status),
                                    };
                                @endphp
                                <tr>
                                    <td><small class="font-monospace text-muted">{{ $payment->external_reference }}</small></td>
                                    <td>
                                        @if($payment->reservation)
                                            <a href="{{ route('client.reservations.show', $payment->reservation) }}" class="text-primary small">
                                                {{ $payment->reservation->code }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->gateway }}</td>
                                    <td><span class="badge text-bg-light">{{ strtoupper($payment->method) }}</span></td>
                                    <td class="small text-muted">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge text-bg-{{ $pColor }}">{{ $pLabel }}</span></td>
                                    <td class="text-end fw-bold">R$ {{ number_format($payment->amount, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end fw-bold text-muted">Total pago (aprovados):</td>
                                <td class="text-end fw-bold text-success">
                                    R$ {{ number_format($payments->whereIn('status', ['approved', 'paid'])->sum('amount'), 2, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
