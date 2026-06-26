@extends('layouts.client')

@section('title', 'Orçamento ' . $quote->protocol)

@section('content')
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

<div class="mb-3">
    <a href="{{ route('client.quotes.index') }}" class="text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Voltar para Orçamentos
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="premium-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">Orçamento {{ $quote->protocol }}</h2>
                    <small class="text-muted">Criado em {{ $quote->created_at->format('d/m/Y \à\s H:i') }}</small>
                </div>
                <span class="badge text-bg-{{ $qColor }} fs-6 px-3">{{ $qLabel }}</span>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Destino</small>
                        <strong>{{ $quote->destination }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Viajantes</small>
                        <strong>{{ $quote->travelers }} pessoa(s)</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Data de ida</small>
                        <strong>{{ $quote->start_date?->format('d/m/Y') ?? 'A definir' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Data de volta</small>
                        <strong>{{ $quote->end_date?->format('d/m/Y') ?? 'A definir' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Orçamento estimado</small>
                        <strong>{{ $quote->budget ? 'R$ ' . number_format($quote->budget, 2, ',', '.') : 'A consultar' }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="admin-subpanel">
                        <small class="text-muted d-block">Origem do contato</small>
                        <strong>{{ ucfirst($quote->source ?? '-') }}</strong>
                    </div>
                </div>
                @if(!empty($quote->payload['observacao']))
                    <div class="col-12">
                        <div class="admin-subpanel">
                            <small class="text-muted d-block">Observações</small>
                            <p class="mb-0">{{ $quote->payload['observacao'] }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="premium-card p-4">
            <h3 class="h6 fw-bold mb-3">Precisa de ajuda?</h3>
            <p class="text-muted small mb-3">Nossa equipe está disponível para atender seu orçamento. Entre em contato!</p>
            <a href="https://wa.me/552199990000" target="_blank" class="btn btn-outline-success w-100 btn-sm mb-2">
                <i class="bi bi-whatsapp me-2"></i>Falar no WhatsApp
            </a>
            <a href="{{ route('client.quotes.index') }}" class="btn btn-outline-secondary w-100 btn-sm">
                <i class="bi bi-list me-2"></i>Ver todos os orçamentos
            </a>
        </div>
    </div>
</div>
@endsection
