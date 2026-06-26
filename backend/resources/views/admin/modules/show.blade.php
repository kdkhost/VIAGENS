@extends('layouts.admin')

@section('title', $record->title)

@section('content')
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

<div class="row g-3">
    <div class="col-xl-8">
        <x-admin.card title="Dados do registro" icon="bi-eye">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $module->name }}</span>
            </x-slot:tools>

            @if($imageUrl)
                <div class="mb-4">
                    <img src="{{ $imageUrl }}" alt="{{ $record->title }}" class="img-fluid rounded" style="max-height: 300px; width: auto;">
                </div>
            @endif

            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <tbody>
                    <tr>
                        <th scope="row">Codigo</th>
                        <td data-label="Codigo">{{ $record->code }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Status</th>
                        <td data-label="Status"><span class="badge text-bg-light">{{ $record->status }}</span></td>
                    </tr>
                    <tr>
                        <th scope="row">Valor</th>
                        <td data-label="Valor">{{ $record->amount ? 'R$ '.number_format((float) $record->amount, 2, ',', '.') : '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Atualizado</th>
                        <td data-label="Atualizado">{{ $record->updated_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                    @foreach($module->fields as $field)
                        @php
                            $value = $record->data[$field['name']] ?? null;
                        @endphp
                        <tr>
                            <th scope="row">{{ $field['label'] }}</th>
                            <td data-label="{{ $field['label'] }}" class="text-break">
                                @if(is_array($value))
                                    {{ json_encode($value, JSON_UNESCAPED_UNICODE) }}
                                @else
                                    {{ $value ?: '-' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-4">
        <x-admin.card title="Acoes" icon="bi-lightning-charge">
            <div class="d-grid gap-2">
                <a class="btn btn-primary" href="{{ route('admin.modules.edit', [$module->slug, $record]) }}">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.modules.index', $module->slug) }}">
                    <i class="bi bi-arrow-left me-1"></i>Voltar para listagem
                </a>
                <button
                    class="btn btn-outline-danger"
                    type="button"
                    data-confirm-delete
                    data-url="{{ route('admin.modules.destroy', [$module->slug, $record]) }}"
                    data-delete-redirect="{{ route('admin.modules.index', $module->slug) }}"
                >
                    <i class="bi bi-trash me-1"></i>Excluir
                </button>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
