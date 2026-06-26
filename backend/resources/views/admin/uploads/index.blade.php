@extends('layouts.admin')

@section('title', 'Uploads')

@section('content')
<x-admin.card title="Biblioteca" icon="bi-images">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $assets->count() }} arquivos</span>
        <a class="btn btn-primary btn-sm" href="{{ route('admin.uploads.create') }}">
            <i class="bi bi-cloud-arrow-up me-1"></i>Enviar arquivo
        </a>
    </x-slot:tools>

    <div class="row g-3">
        @forelse($assets as $asset)
            <div class="col-sm-6 col-lg-4 col-xxl-3">
                <div class="upload-asset-card border rounded p-3 h-100">
                    <div class="fw-semibold text-truncate">{{ $asset->original_name }}</div>
                    <div class="small text-muted text-break">{{ $asset->mime_type }}</div>
                    <div class="small">Peso: {{ $asset->metadata['human_size'] ?? number_format($asset->size / 1024, 2, ',', '.').' KB' }}</div>
                    <div class="small">Dimensao: {{ $asset->width ?: '-' }} x {{ $asset->height ?: '-' }}</div>
                    <button class="btn btn-sm btn-outline-danger mt-2" data-confirm-delete data-url="{{ route('admin.uploads.destroy', $asset) }}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-12 text-muted">Nenhum arquivo enviado.</div>
        @endforelse
    </div>
</x-admin.card>
@endsection
