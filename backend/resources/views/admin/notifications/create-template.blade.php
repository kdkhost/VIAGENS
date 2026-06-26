@extends('layouts.admin')

@section('title', 'Novo template')

@section('content')
<x-admin.card title="Template personalizado" icon="bi-file-earmark-richtext">
    <x-slot:tools>
        <span class="badge text-bg-primary">AJAX</span>
    </x-slot:tools>

    <form class="js-ajax-form" method="post" action="{{ route('admin.notifications.templates.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="channel">Canal</label>
                <select class="form-select" id="channel" name="channel" required>
                    <option value="email">E-mail</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="push">Push</option>
                    <option value="sistema">Sistema</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" id="slug" name="slug" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="name">Nome</label>
                <input class="form-control" id="name" name="name" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="subject">Assunto</label>
                <input class="form-control" id="subject" name="subject">
            </div>
            <div class="col-12">
                <label class="form-label" for="body">Mensagem</label>
                <textarea class="form-control summernote" id="body" name="body" rows="8" required></textarea>
                <div class="form-text">
                    Variaveis aceitas:
                    <span class="badge text-bg-light">&#123;&#123;nome&#125;&#125;</span>
                    <span class="badge text-bg-light">&#123;&#123;valor&#125;&#125;</span>
                    <span class="badge text-bg-light">&#123;&#123;protocolo&#125;&#125;</span>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.notifications.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-save me-1"></i>Salvar template
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
