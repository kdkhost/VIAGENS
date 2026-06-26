@extends('layouts.admin')

@section('title', 'Aparência do Sistema')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <x-admin.card title="Aparência e Identidade" icon="bi-image">
            <form class="js-ajax-form" method="post" action="{{ route('admin.settings.appearance.update') }}" enctype="multipart/form-data" data-reload-on-success="true">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold" for="app_name">Nome do Sistema</label>
                    <input class="form-control" id="app_name" name="app_name" type="text" value="{{ $appName }}" required>
                    <div class="form-text">Usado em títulos e no logotipo de texto.</div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">Logotipo (Menu e Login)</label>
                        <div id="logo-dropzone" class="dropzone ajax-upload-zone" data-field-name="logo">
                            <div class="dz-message">
                                <i class="bi bi-cloud-arrow-up fs-1 mb-2 d-block"></i>
                                <p class="mb-0">Arraste a imagem aqui ou clique para selecionar</p>
                                <small class="text-muted">Tamanho ideal: fundo transparente (PNG) • Máx: 2MB</small>
                            </div>
                        </div>
                        <div class="upload-progress mt-2 d-none" data-upload-progress>
                            <div class="d-flex justify-content-between small mb-1">
                                <span data-upload-label>Enviando imagem...</span>
                                <span data-upload-percent>0%</span>
                            </div>
                            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%" data-upload-bar></div>
                            </div>
                            <div class="small text-muted mt-1" data-upload-time>Tempo restante calculando...</div>
                        </div>
                        @if($logo)
                            <div class="mt-2 position-relative">
                                <img src="{{ asset('storage/' . $logo) }}" alt="Logo atual" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_logo" id="remove_logo" value="1">
                                    <label class="form-check-label" for="remove_logo">Remover logo atual</label>
                                </div>
                            </div>
                        @endif
                        <input type="hidden" name="logo" id="logo" value="{{ $logo }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">Favicon (Ícone da aba)</label>
                        <div id="favicon-dropzone" class="dropzone ajax-upload-zone" data-field-name="favicon">
                            <div class="dz-message">
                                <i class="bi bi-cloud-arrow-up fs-1 mb-2 d-block"></i>
                                <p class="mb-0">Arraste a imagem aqui ou clique para selecionar</p>
                                <small class="text-muted">Tamanho ideal: 32x32px ou 64x64px (ICO/PNG) • Máx: 512KB</small>
                            </div>
                        </div>
                        <div class="upload-progress mt-2 d-none" data-upload-progress>
                            <div class="d-flex justify-content-between small mb-1">
                                <span data-upload-label>Enviando imagem...</span>
                                <span data-upload-percent>0%</span>
                            </div>
                            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%" data-upload-bar></div>
                            </div>
                            <div class="small text-muted mt-1" data-upload-time>Tempo restante calculando...</div>
                        </div>
                        @if($favicon)
                            <div class="mt-2 position-relative">
                                <img src="{{ asset('storage/' . $favicon) }}" alt="Favicon atual" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_favicon" id="remove_favicon" value="1">
                                    <label class="form-check-label" for="remove_favicon">Remover favicon atual</label>
                                </div>
                            </div>
                        @endif
                        <input type="hidden" name="favicon" id="favicon" value="{{ $favicon }}">
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-end">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check-lg me-2"></i>Salvar Aparência
                    </button>
                </div>
            </form>
        </x-admin.card>
    </div>

    <div class="col-lg-4">
        <x-admin.card title="Pré-visualização" icon="bi-eye">
            <div class="text-center py-4 bg-dark rounded shadow-sm">
                @if($logo)
                    <img src="{{ asset('storage/' . $logo) }}" alt="Logo" style="max-height: 40px;" class="mb-2">
                @else
                    <i class="bi bi-compass text-gold fs-3 me-2"></i>
                @endif
                <h4 class="text-white mb-0 mt-2">{{ $appName }}</h4>
            </div>
            <p class="text-muted small mt-3 text-center">Como sua marca aparecerá no topo do menu escuro.</p>
        </x-admin.card>
    </div>
</div>
@endsection
