@extends('layouts.admin')

@section('title', 'Editar orcamento')

@section('content')
<div class="row g-3">
    <div class="col-xl-7">
        <x-admin.card title="Editar status do orcamento" icon="bi-pencil-square">
            <form class="js-ajax-form" method="post" action="{{ route('admin.operations.quotes.update', $quote) }}">
                @csrf
                @method('PUT')

                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" required>
                    @foreach(['novo', 'em_atendimento', 'proposta_enviada', 'convertido', 'perdido'] as $status)
                        <option value="{{ $status }}" @selected($quote->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>

                <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
                    <a class="btn btn-outline-secondary" href="{{ route('admin.operations.index') }}">
                        <i class="bi bi-arrow-left me-1"></i>Voltar
                    </a>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-save me-1"></i>Salvar status
                    </button>
                </div>
            </form>
        </x-admin.card>
    </div>
    <div class="col-xl-5">
        <x-admin.card title="Dados do orcamento" icon="bi-chat-dots">
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <tbody>
                    <tr><th>Protocolo</th><td data-label="Protocolo">{{ $quote->protocol }}</td></tr>
                    <tr><th>Cliente</th><td data-label="Cliente">{{ $quote->name }}</td></tr>
                    <tr><th>Destino</th><td data-label="Destino">{{ $quote->destination }}</td></tr>
                    <tr><th>Status atual</th><td data-label="Status atual"><span class="badge text-bg-light">{{ $quote->status }}</span></td></tr>
                    <tr><th>Recebido em</th><td data-label="Recebido em">{{ $quote->created_at?->format('d/m/Y H:i') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
