@extends('layouts.admin')

@section('title', 'Teste WhatsApp')

@section('content')
<x-admin.card title="Teste WhatsApp" icon="bi-whatsapp">
    <form class="js-ajax-form" method="post" action="{{ route('admin.notifications.whatsapp.test') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="number">Numero</label>
                <input class="form-control" id="number" name="number" data-mask="whatsapp" inputmode="tel" autocomplete="tel" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="message">Mensagem</label>
                <textarea class="form-control" id="message" name="message" rows="7" required>Ola, este e um teste da Role Carioca Viagens.</textarea>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.notifications.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-success" type="submit">
                <i class="bi bi-whatsapp me-1"></i>Enviar teste
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
