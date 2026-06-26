@extends('layouts.admin')

@section('title', $module->name)

@section('content')
<div
    data-module-list
    data-endpoint="{{ route('admin.modules.data', $module->slug, false) }}"
    data-base="{{ route('admin.modules.index', $module->slug, false) }}"
    data-create="{{ route('admin.modules.create', $module->slug, false) }}"
>
    <x-admin.card title="Registros" icon="bi-table">
        <x-slot:tools>
            <span class="badge text-bg-light">{{ $module->group }}</span>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.modules.create', $module->slug) }}">
                <i class="bi bi-plus-lg me-1"></i>Novo registro
            </a>
        </x-slot:tools>

        <form class="row g-2 mb-3" data-module-search-form>
            <div class="col-12 col-md-8 col-xl-9">
                <label class="visually-hidden" for="module-search">Buscar</label>
                <input class="form-control" id="module-search" name="search" placeholder="Buscar por titulo, codigo ou status">
            </div>
            <div class="col-12 col-md-4 col-xl-3 d-grid">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
            </div>
        </form>

        <div class="table-responsive responsive-table">
            <table class="table align-middle" id="records-table">
                <thead>
                <tr>
                    <th>Imagem</th>
                    <th>Registro</th>
                    <th>Status</th>
                    <th>Valor</th>
                    <th>Atualizado</th>
                    <th class="text-end">Acoes</th>
                </tr>
                </thead>
                <tbody>
                @forelse($records as $record)
                    @php
                        $recordData = $record->data ?? [];
                        $recordImage = $recordData['imagem'] ?? null;
                        $recordImages = $recordData['imagens'] ?? [];
                        $imageUrl = null;
                        
                        if ($recordImage) {
                            $imageUrl = asset('storage/' . $recordImage);
                        } elseif (is_array($recordImages) && count($recordImages) > 0) {
                            $imageUrl = asset('storage/' . $recordImages[0]);
                        }
                    @endphp
                    <tr>
                        <td data-label="Imagem">
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $record->title }}" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 48px; height: 48px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td data-label="Registro">
                            <strong>{{ $record->title }}</strong>
                            <div class="small text-muted">{{ $record->code }}</div>
                        </td>
                        <td data-label="Status">
                            <span class="badge text-bg-light">{{ $record->status }}</span>
                        </td>
                        <td data-label="Valor">{{ $record->amount ? 'R$ '.number_format((float) $record->amount, 2, ',', '.') : '-' }}</td>
                        <td data-label="Atualizado">{{ $record->updated_at?->format('d/m/Y H:i') }}</td>
                        <td data-label="Acoes" class="text-end">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Acoes do registro">
                                <a class="btn btn-outline-secondary" href="{{ route('admin.modules.show', [$module->slug, $record]) }}" title="Visualizar">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="btn btn-outline-primary" href="{{ route('admin.modules.edit', [$module->slug, $record]) }}" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-outline-danger" type="button" data-confirm-delete data-url="{{ route('admin.modules.destroy', [$module->slug, $record]) }}" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted">Nenhum registro cadastrado.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <x-slot:footer>
                {{ $records->links() }}
            </x-slot:footer>
        @endif
    </x-admin.card>
</div>
@endsection
