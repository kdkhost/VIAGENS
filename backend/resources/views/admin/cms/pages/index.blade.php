@extends('layouts.admin')

@section('title', 'Páginas Dinâmicas')

@section('content')
<x-admin.card title="Gerenciar Páginas" icon="bi-file-earmark-text">
    <x-slot:tools>
        <a class="btn btn-primary btn-sm" href="{{ route('admin.cms.pages.create') }}">
            <i class="bi bi-plus-lg me-1"></i>Nova Página
        </a>
    </x-slot:tools>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>URL (Slug)</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                    <tr>
                        <td class="fw-bold">{{ $page->title }}</td>
                        <td><span class="text-muted">/{{ $page->slug }}</span></td>
                        <td>
                            @if($page->is_published)
                                <span class="badge text-bg-success">Publicada</span>
                            @else
                                <span class="badge text-bg-secondary">Rascunho</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.cms.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.cms.pages.destroy', $page) }}" method="POST" class="d-inline js-ajax-form" data-confirm="Tem certeza que deseja excluir esta página?">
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
                        <td colspan="4" class="text-center text-muted py-4">Nenhuma página cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
