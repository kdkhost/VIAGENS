@extends('layouts.admin')

@section('title', 'Editar Banner')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <x-admin.card title="Editar Banner" icon="bi-pencil">
            <x-slot:tools>
                <a href="{{ route('admin.cms.banners.index') }}" class="btn btn-sm btn-outline-secondary">Voltar</a>
            </x-slot:tools>

            <form class="js-ajax-form" method="POST" action="{{ route('admin.cms.banners.update', $banner) }}" enctype="multipart/form-data" data-reload-on-success="true">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Título Principal</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $banner->title }}" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label for="subtitle" class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{ $banner->subtitle }}" maxlength="255">
                    </div>
                    <div class="col-12">
                        <label for="link_url" class="form-label">Link (URL) do botão/banner</label>
                        <input type="url" class="form-control" id="link_url" name="link_url" value="{{ $banner->link_url }}" placeholder="https://...">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Alterar Imagem Desktop</label>
                        <div id="desktop-dropzone" class="dropzone ajax-upload-zone" data-field-name="image_path">
                            <div class="dz-message">
                                <i class="bi bi-cloud-arrow-up fs-1 mb-2 d-block"></i>
                                <p class="mb-0">Arraste a imagem aqui ou clique para selecionar</p>
                                <small class="text-muted">Tamanho ideal: 1920x800px • Máx: 5MB</small>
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
                        <input type="hidden" name="image_path" id="image_path" value="{{ $banner->image_path }}">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Alterar Imagem Mobile</label>
                        <div id="mobile-dropzone" class="dropzone ajax-upload-zone" data-field-name="mobile_image_path">
                            <div class="dz-message">
                                <i class="bi bi-cloud-arrow-up fs-1 mb-2 d-block"></i>
                                <p class="mb-0">Arraste a imagem aqui ou clique para selecionar</p>
                                <small class="text-muted">Tamanho ideal: 800x1000px • Máx: 5MB</small>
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
                        <input type="hidden" name="mobile_image_path" id="mobile_image_path" value="{{ $banner->mobile_image_path }}">
                    </div>

                    <div class="col-md-6">
                        <label for="order" class="form-label">Ordem de Exibição</label>
                        <input type="number" class="form-control" id="order" name="order" value="{{ $banner->order }}">
                        <div class="form-text small">Números menores aparecem primeiro.</div>
                    </div>

                    <div class="col-md-6 d-flex align-items-end pb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked($banner->is_active)>
                            <label class="form-check-label" for="is_active">Banner Ativo (Visível no site)</label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Salvar Alterações</button>
            </form>
        </x-admin.card>
    </div>
    
    <div class="col-lg-4">
        <x-admin.card title="Imagens Atuais" icon="bi-images">
            <div class="mb-4">
                <label class="form-label fw-semibold text-muted">Desktop</label>
                <img src="{{ asset('storage/' . $banner->image_path) }}" class="img-fluid rounded border w-100" alt="Desktop">
            </div>
            
            <div>
                <label class="form-label fw-semibold text-muted">Mobile</label>
                @if($banner->mobile_image_path)
                    <img src="{{ asset('storage/' . $banner->mobile_image_path) }}" class="img-fluid rounded border w-100" style="max-width: 250px; display: block; margin: 0 auto;" alt="Mobile">
                @else
                    <div class="bg-light border rounded p-3 text-center text-muted">
                        <i class="bi bi-phone text-secondary fs-1"></i><br>
                        Nenhuma imagem mobile específica. O sistema usará a versão desktop.
                    </div>
                @endif
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
