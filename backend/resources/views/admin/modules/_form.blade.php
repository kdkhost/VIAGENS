@php
    $record = $record ?? null;
    $isEdit = (bool) $record;
    $data = $record?->data ?? [];
    $statusOptions = ['ativo', 'pendente', 'aprovado', 'cancelado', 'inativo'];
@endphp

<form
    class="js-ajax-form"
    method="post"
    action="{{ $isEdit ? route('admin.modules.update', [$module->slug, $record]) : route('admin.modules.store', $module->slug) }}"
>
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-12 col-lg-3">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                @foreach($statusOptions as $status)
                    <option value="{{ $status }}" @selected(old('status', $record?->status ?? 'ativo') === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-lg-9">
            <label class="form-label">Imagem Principal</label>
            <div id="imagem-dropzone" class="dropzone ajax-upload-zone" data-field-name="imagem">
                <div class="dz-message">
                    <i class="bi bi-cloud-arrow-up fs-1 mb-2 d-block"></i>
                    <p class="mb-0">Arraste a imagem aqui ou clique para selecionar</p>
                    <small class="text-muted">Tamanho ideal: 1200x630px (2:1) • Máx: 5MB</small>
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
            @if($isEdit && !empty($data['imagem']))
                <div class="mt-2 position-relative">
                    <img src="{{ asset('storage/' . $data['imagem']) }}" alt="Imagem atual" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_imagem" id="remove_imagem" value="1">
                        <label class="form-check-label" for="remove_imagem">Remover imagem atual</label>
                    </div>
                </div>
            @endif
            <input type="hidden" name="imagem_path" id="imagem_path" value="{{ $data['imagem'] ?? '' }}">
        </div>

        @foreach($module->fields as $field)
            @php
                $name = $field['name'];
                $type = $field['type'];
                $value = old($name, $data[$name] ?? '');
                $mask = match($type) {
                    'document' => 'document',
                    'phone' => 'phone',
                    'whatsapp' => 'whatsapp',
                    'cep' => 'cep',
                    'money' => 'money',
                    'percent' => 'percent',
                    'pix' => 'pix',
                    'card' => 'card',
                    'date' => 'date',
                    'datetime' => 'datetime',
                    default => null,
                };
                $column = in_array($type, ['textarea', 'richtext'], true) ? 'col-12' : 'col-12 col-lg-6';
            @endphp
            <div class="{{ $column }}">
                <label class="form-label" for="field-{{ $name }}">{{ $field['label'] }}</label>
                @if($type === 'textarea')
                    <textarea class="form-control" id="field-{{ $name }}" name="{{ $name }}" rows="4" @required($field['required'] ?? false)>{{ $value }}</textarea>
                @elseif($type === 'richtext')
                    <textarea class="form-control summernote" id="field-{{ $name }}" name="{{ $name }}" rows="6" @required($field['required'] ?? false)>{{ $value }}</textarea>
                @elseif($type === 'select')
                    <select class="form-select" id="field-{{ $name }}" name="{{ $name }}" @required($field['required'] ?? false)>
                        <option value="">Selecione</option>
                        @foreach(($field['options'] ?? []) as $option)
                            <option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                @else
                    <input
                        class="form-control"
                        id="field-{{ $name }}"
                        name="{{ $name }}"
                        type="{{ $type === 'email' ? 'email' : ($type === 'number' ? 'number' : 'text') }}"
                        value="{{ $value }}"
                        @if($mask) data-mask="{{ $mask }}" @endif
                        @required($field['required'] ?? false)
                    >
                @endif
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
        <a class="btn btn-outline-secondary" href="{{ route('admin.modules.index', $module->slug) }}">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Salvar alteracoes' : 'Cadastrar registro' }}
        </button>
    </div>
</form>
