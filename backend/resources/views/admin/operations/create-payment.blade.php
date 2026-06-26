@extends('layouts.admin')

@section('title', 'Novo pagamento')

@section('content')
<x-admin.card title="Novo pagamento" icon="bi-credit-card">
    <form class="js-ajax-form" method="post" action="{{ route('admin.operations.payments.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="reservation_id">Reserva</label>
                <select class="form-select" id="reservation_id" name="reservation_id">
                    <option value="">Sem reserva vinculada</option>
                    @foreach($reservations as $reservation)
                        <option value="{{ $reservation->id }}">{{ $reservation->code }} - {{ $reservation->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="customer_id">Cliente</label>
                <select class="form-select" id="customer_id" name="customer_id">
                    <option value="">Selecione</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="gateway">Gateway</label>
                <select class="form-select" id="gateway" name="gateway">
                    @foreach($gateways as $gateway)
                        <option value="{{ $gateway->code }}" @selected($gateway->is_default)>
                            {{ $gateway->name }} {{ $gateway->is_default ? '(padrao)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="method">Metodo</label>
                <select class="form-select" id="method" name="method" required>
                    <option value="pix">PIX</option>
                    <option value="boleto">Boleto</option>
                    <option value="cartao">Cartao</option>
                    <option value="transferencia">Transferencia</option>
                    <option value="manual">Manual</option>
                </select>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="amount">Valor</label>
                <input class="form-control" id="amount" name="amount" data-mask="money" required>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="installments">Parcelas</label>
                <input class="form-control" id="installments" name="installments" type="number" min="1" max="24" value="1">
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Descricao</label>
                <input class="form-control" id="description" name="description" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="payer_email">E-mail do pagador</label>
                <input class="form-control" id="payer_email" name="payer_email" type="email" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="payer_document">CPF/CNPJ</label>
                <input class="form-control" id="payer_document" name="payer_document" data-mask="document">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="card_token">Token do cartao</label>
                <input class="form-control" id="card_token" name="card_token" autocomplete="off">
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="payment_method_id">Metodo MP</label>
                <input class="form-control" id="payment_method_id" name="payment_method_id" placeholder="visa">
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.operations.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-credit-card me-1"></i>Registrar pagamento
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
