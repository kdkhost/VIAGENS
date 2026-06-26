@extends('layouts.admin')

@section('title', 'Nova Página')

@section('content')
<div class="row">
    <div class="col-12">
        <x-admin.card title="Cadastrar Página Dinâmica" icon="bi-plus-circle">
            <x-slot:tools>
                <a href="{{ route('admin.cms.pages.index') }}" class="btn btn-sm btn-outline-secondary">Voltar</a>
            </x-slot:tools>

            <form class="js-ajax-form" method="POST" action="{{ route('admin.cms.pages.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-bold">Título da Página</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255">
                        <div class="form-text small">Ex: Sobre Nós, Política de Privacidade.</div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="slug" class="form-label fw-bold">URL Slug (Opcional)</label>
                        <input type="text" class="form-control" id="slug" name="slug" maxlength="255">
                        <div class="form-text small">Ex: sobre-nos. Se vazio, será gerado automaticamente do título.</div>
                    </div>

                    <div class="col-12">
                        <label for="meta_description" class="form-label fw-bold">Meta Description (SEO)</label>
                        <input type="text" class="form-control" id="meta_description" name="meta_description" maxlength="255">
                        <div class="form-text small">Breve resumo da página para aparecer no Google (Máx 160 caracteres recomendado).</div>
                    </div>
                    
                    <div class="col-12">
                        <label for="content" class="form-label fw-bold">Conteúdo (HTML)</label>
                        <textarea class="form-control summernote" id="content" name="content" rows="15"></textarea>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" checked>
                            <label class="form-check-label fw-bold" for="is_published">Página Publicada</label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Salvar Página</button>
            </form>
        </x-admin.card>
    </div>
</div>
@endsection
