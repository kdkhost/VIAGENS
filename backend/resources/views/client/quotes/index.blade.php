@extends('layouts.client')

@section('title', 'Meus Orçamentos')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <div class="premium-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1"><i class="bi bi-file-earmark-text text-primary me-2"></i>Meus Orçamentos</h2>
                    <p class="text-muted mb-0">Acompanhe o status das suas solicitações de viagem.</p>
                </div>
                <span class="badge text-bg-primary fs-6 px-3">{{ $quotes->count() }} solicitação(ões)</span>
            </div>

            @if($quotes->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Você ainda não possui orçamentos. <a href="{{ route('client.dashboard') }}">Voltar ao Dashboard</a></p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Protocolo</th>
                                <th>Destino</th>
                                <th>Período</th>
                                <th>Viajantes</th>
                                <th>Orçamento</th>
                                <th>Status</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quotes as $quote)
                                @php
                                    $qColor = match($quote->status) {
                                        'novo'           => 'info',
                                        'em_atendimento' => 'warning',
                                        'aprovado'       => 'success',
                                        'cancelado'      => 'danger',
                                        default          => 'secondary',
                                    };
                                    $qLabel = match($quote->status) {
                                        'novo'           => 'Novo',
                                        'em_atendimento' => 'Em atendimento',
                                        'aprovado'       => 'Aprovado',
                                        'cancelado'      => 'Cancelado',
                                        default          => ucfirst($quote->status),
                                    };
                                @endphp
                                <tr>
                                    <td><strong>{{ $quote->protocol }}</strong></td>
                                    <td>{{ $quote->destination }}</td>
                                    <td class="small text-muted">
                                        {{ $quote->start_date?->format('d/m/Y') ?? '-' }}
                                        @if($quote->end_date) → {{ $quote->end_date->format('d/m/Y') }} @endif
                                    </td>
                                    <td>{{ $quote->travelers }}</td>
                                    <td>{{ $quote->budget ? 'R$ ' . number_format($quote->budget, 2, ',', '.') : '-' }}</td>
                                    <td><span class="badge text-bg-{{ $qColor }}">{{ $qLabel }}</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('client.quotes.show', $quote) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
