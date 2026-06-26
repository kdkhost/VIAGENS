@extends('layouts.admin')

@section('title', 'Nova reserva')

@section('content')
<x-admin.card title="Nova reserva" icon="bi-suitcase2">
    <form class="js-ajax-form" method="post" action="{{ route('admin.operations.reservations.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="customer_id">Cliente</label>
                <select class="form-select" id="customer_id" name="customer_id">
                    <option value="">Selecione</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="title">Viagem</label>
                <input class="form-control" id="title" name="title" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="starts_on">Inicio</label>
                <input class="form-control" id="starts_on" name="starts_on" data-mask="date">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="ends_on">Fim</label>
                <input class="form-control" id="ends_on" name="ends_on" data-mask="date">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="travelers">Viajantes</label>
                <input class="form-control" id="travelers" name="travelers" type="number" min="1" value="1">
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="gross_amount">Valor bruto</label>
                <input class="form-control" id="gross_amount" name="gross_amount" data-mask="money" required>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.operations.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-save me-1"></i>Cadastrar reserva
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
