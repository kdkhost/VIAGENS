@extends('layouts.admin')

@section('title', 'Operacao')

@section('content')
<div class="row g-3">
    <div class="col-xl-4">
        <x-admin.info-box title="Orcamentos" value="{{ $quotes->count() }}" icon="bi-chat-dots" description="Pedidos recentes" />
    </div>
    <div class="col-xl-4">
        <x-admin.info-box title="Reservas" value="{{ $reservations->count() }}" icon="bi-suitcase2" description="Reservas cadastradas" variant="success" />
    </div>
    <div class="col-xl-4">
        <x-admin.info-box title="Pagamentos" value="{{ $payments->count() }}" icon="bi-cash-stack" description="Transacoes recentes" variant="info" />
    </div>
</div>

<div class="d-flex flex-wrap gap-2 my-3">
    <a class="btn btn-primary" href="{{ route('admin.operations.reservations.create') }}">
        <i class="bi bi-plus-lg me-1"></i>Nova reserva
    </a>
    <a class="btn btn-outline-primary" href="{{ route('admin.operations.payments.create') }}">
        <i class="bi bi-credit-card me-1"></i>Novo pagamento
    </a>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <x-admin.card title="Reservas" icon="bi-list-check">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $reservations->count() }} registros</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Codigo</th><th>Cliente</th><th>Viagem</th><th>Status</th><th class="text-end">Valor</th></tr></thead>
                    <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td data-label="Codigo">{{ $reservation->code }}</td>
                            <td data-label="Cliente">{{ $reservation->customer?->name ?: '-' }}</td>
                            <td data-label="Viagem">{{ $reservation->title }}</td>
                            <td data-label="Status"><span class="badge text-bg-light">{{ $reservation->status }}</span></td>
                            <td data-label="Valor" class="text-end">R$ {{ number_format((float) $reservation->gross_amount, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nenhuma reserva cadastrada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-5">
        <x-admin.card title="Pagamentos" icon="bi-cash-stack">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $payments->count() }} transacoes</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Metodo</th><th>Cliente</th><th>Status</th><th class="text-end">Valor</th></tr></thead>
                    <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td data-label="Metodo">{{ strtoupper($payment->method) }}</td>
                            <td data-label="Cliente">{{ $payment->customer?->name ?: $payment->payer_email }}</td>
                            <td data-label="Status"><span class="badge text-bg-light">{{ $payment->status }}</span></td>
                            <td data-label="Valor" class="text-end">R$ {{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum pagamento registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<x-admin.card title="Orcamentos recentes" icon="bi-chat-dots" class="mt-3">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $quotes->count() }} pedidos</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead><tr><th>Protocolo</th><th>Cliente</th><th>Destino</th><th>Status</th><th class="text-end">Acoes</th></tr></thead>
            <tbody>
            @forelse($quotes as $quote)
                <tr>
                    <td data-label="Protocolo"><strong>{{ $quote->protocol }}</strong></td>
                    <td data-label="Cliente">{{ $quote->name }}</td>
                    <td data-label="Destino">{{ $quote->destination }}</td>
                    <td data-label="Status"><span class="badge text-bg-light">{{ $quote->status }}</span></td>
                    <td data-label="Acoes" class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.operations.quotes.edit', $quote) }}">
                            <i class="bi bi-pencil me-1"></i>Editar status
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Nenhum orcamento recebido.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
