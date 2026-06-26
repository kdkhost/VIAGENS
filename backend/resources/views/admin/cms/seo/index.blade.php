@extends('layouts.admin')

@section('title', 'Configurações de SEO e Scripts')

@section('content')
<div class="row">
    <div class="col-lg-10">
        <x-admin.card title="SEO & Scripts Globais" icon="bi-search">
            <form class="js-ajax-form" method="POST" action="{{ route('admin.cms.seo.update') }}" data-reload-on-success="true">
                @csrf

                <h4 class="h6 fw-bold mb-3 mt-2"><i class="bi bi-google me-2 text-primary"></i>Tags Globais (SEO)</h4>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="global_title" class="form-label">Título Global (Padrão)</label>
                        <input type="text" class="form-control" id="global_title" name="global_title" value="{{ $seoTitle }}" maxlength="255">
                        <div class="form-text small">Exibido na aba do navegador quando a página não possuir um título específico.</div>
                    </div>
                    
                    <div class="col-12">
                        <label for="global_description" class="form-label">Meta Description Global</label>
                        <textarea class="form-control" id="global_description" name="global_description" rows="2" maxlength="500">{{ $seoDescription }}</textarea>
                        <div class="form-text small">Resumo do seu site para o Google (Máx. 160 caracteres recomendado).</div>
                    </div>

                    <div class="col-12">
                        <label for="global_keywords" class="form-label">Palavras-chave (Keywords)</label>
                        <input type="text" class="form-control" id="global_keywords" name="global_keywords" value="{{ $seoKeywords }}" maxlength="500">
                        <div class="form-text small">Separadas por vírgula (ex: viagens, pacotes, excursões). Menos relevante para SEO moderno, mas útil para buscas internas.</div>
                    </div>
                </div>

                <hr class="my-4">
                
                <h4 class="h6 fw-bold mb-3"><i class="bi bi-code-slash me-2 text-danger"></i>Injeção de Scripts (Analytics, Pixel, etc.)</h4>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="script_head" class="form-label">Scripts no <code>&lt;head&gt;</code></label>
                        <textarea class="form-control font-monospace" id="script_head" name="script_head" rows="6" dir="ltr">{{ $scriptHead }}</textarea>
                        <div class="form-text small">Cole aqui tags do Google Analytics, Meta Pixel, Google Tag Manager. Não esqueça as tags <code>&lt;script&gt;</code>.</div>
                    </div>
                    
                    <div class="col-12">
                        <label for="script_body" class="form-label">Scripts no fim do <code>&lt;body&gt;</code></label>
                        <textarea class="form-control font-monospace" id="script_body" name="script_body" rows="6" dir="ltr">{{ $scriptBody }}</textarea>
                        <div class="form-text small">Cole aqui scripts de chat (ex: JivoChat, Tawk.to) ou Tag Manager (noscript).</div>
                    </div>
                </div>

                <hr class="my-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Salvar Configurações</button>
            </form>
        </x-admin.card>
    </div>
</div>
@endsection
