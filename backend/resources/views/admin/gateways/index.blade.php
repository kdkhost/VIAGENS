@extends('layouts.admin')

@section('title', 'Gateways de pagamento')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-primary" href="{{ route('admin.gateways.create') }}">
        <i class="bi bi-plus-lg me-1"></i>Novo gateway
    </a>
    <a class="btn btn-outline-secondary" href="{{ route('admin.integrations.index') }}">
        <i class="bi bi-arrow-left me-1"></i>Integracoes
    </a>
</div>

<x-admin.card title="Gateways configurados" icon="bi-credit-card-2-front">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $gateways->count() }} gateways</span>
    </x-slot:tools>
    <div class="table-responsive responsive-table">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Gateway</th>
                    <th>Provedor</th>
                    <th>Metodos</th>
                    <th>Status</th>
                    <th>Transacoes</th>
                    <th class="text-end">Acoes</th>
                </tr>
            </thead>
            <tbody>
            @forelse($gateways as $gateway)
                <tr>
                    <td data-label="Gateway">
                        <strong>{{ $gateway->name }}</strong>
                        <div class="small text-muted">{{ $gateway->code }} {{ $gateway->is_default ? '- padrao' : '' }}</div>
                    </td>
                    <td data-label="Provedor">{{ $gateway->provider }} / {{ $gateway->environment }}</td>
                    <td data-label="Metodos">{{ implode(', ', $gateway->methods ?: []) }}</td>
                    <td data-label="Status">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge {{ $gateway->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $gateway->is_active ? 'Ativo' : 'Inativo' }}</span>
                            @if(!$gateway->is_active)
                                <form class="js-ajax-form" method="post" action="{{ route('admin.gateways.activate', $gateway) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-success" type="submit" title="Ativar"><i class="bi bi-check-lg"></i></button>
                                </form>
                            @endif
                        </div>
                    </td>
                    <td data-label="Transacoes">{{ number_format($gateway->transactions_count, 0, ',', '.') }}</td>
                    <td data-label="Acoes" class="text-end">
                        <div class="btn-group btn-group-sm" role="group" aria-label="Acoes do gateway">
                            <form class="js-ajax-form" method="post" action="{{ route('admin.gateways.test', $gateway) }}">
                                @csrf
                                <button class="btn btn-outline-info" type="submit" title="Testar"><i class="bi bi-lightning-charge"></i></button>
                            </form>
                            <a class="btn btn-outline-primary" href="{{ route('admin.gateways.edit', $gateway) }}" title="Editar"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Nenhum gateway cadastrado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
