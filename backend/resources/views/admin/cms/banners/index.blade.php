@extends('layouts.admin')

@section('title', 'Banners do Site')

@section('content')
<x-admin.card title="Gerenciar Banners" icon="bi-images">
    <x-slot:tools>
        <a class="btn btn-primary btn-sm" href="{{ route('admin.cms.banners.create') }}">
            <i class="bi bi-plus-lg me-1"></i>Novo Banner
        </a>
    </x-slot:tools>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Ordem</th>
                    <th style="width: 120px;">Imagem</th>
                    <th>Título / Subtítulo</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $banner->order }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="Banner" class="img-fluid rounded border" style="max-height: 50px;">
                        </td>
                        <td>
                            <strong class="d-block">{{ $banner->title ?? 'Sem título' }}</strong>
                            <small class="text-muted">{{ $banner->subtitle ?? '-' }}</small>
                        </td>
                        <td>
                            @if($banner->is_active)
                                <span class="badge text-bg-success">Ativo</span>
                            @else
                                <span class="badge text-bg-secondary">Inativo</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.cms.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.cms.banners.destroy', $banner) }}" method="POST" class="d-inline js-ajax-form" data-confirm="Tem certeza que deseja excluir este banner?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Nenhum banner cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
