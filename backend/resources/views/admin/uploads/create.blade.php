@extends('layouts.admin')

@section('title', 'Enviar arquivos')

@section('content')
<x-admin.card title="Enviar arquivos" icon="bi-cloud-arrow-up">
    <form id="upload-dropzone" class="dropzone ajax-upload-zone" data-url="{{ route('admin.uploads.store') }}" data-redirect="{{ route('admin.uploads.index') }}">
        @csrf
    </form>
    <div class="upload-progress mt-3 d-none" data-upload-progress>
        <div class="d-flex justify-content-between small mb-1">
            <span data-upload-label>Preparando envio</span>
            <span data-upload-percent>0%</span>
        </div>
        <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%" data-upload-bar></div>
        </div>
        <div class="small text-muted mt-1" data-upload-time>Tempo restante calculando...</div>
    </div>
    <p class="small text-muted mt-3 mb-0">Imagens sao convertidas para WebP quando a extensao GD estiver ativa.</p>

    <x-slot:footer>
        <a class="btn btn-outline-secondary" href="{{ route('admin.uploads.index') }}">
            <i class="bi bi-arrow-left me-1"></i>Voltar para biblioteca
        </a>
    </x-slot:footer>
</x-admin.card>
@endsection
