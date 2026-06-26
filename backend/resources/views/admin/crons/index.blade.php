@extends('layouts.admin')

@section('title', 'Cron interno')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-primary" href="{{ route('admin.crons.create') }}">
        <i class="bi bi-plus-lg me-1"></i>Nova tarefa
    </a>
    <span class="badge text-bg-light align-self-center">Daemon: php artisan internal-cron:daemon</span>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <x-admin.card title="Tarefas configuradas" icon="bi-clock-history">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $tasks->count() }} tarefas</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Tarefa</th><th>Agenda</th><th>Status</th><th>Proxima</th><th class="text-end">Acoes</th></tr></thead>
                    <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td data-label="Tarefa">
                                <strong>{{ $task->name }}</strong>
                                <div class="small text-muted">{{ $task->command }}</div>
                            </td>
                            <td data-label="Agenda">A cada {{ $task->frequency_minutes }} min</td>
                            <td data-label="Status">
                                <span class="badge {{ $task->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $task->is_active ? $task->status : 'inativa' }}</span>
                            </td>
                            <td data-label="Proxima">{{ $task->next_run_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td data-label="Acoes" class="text-end">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Acoes da tarefa">
                                    <form class="js-ajax-form" method="post" action="{{ route('admin.crons.run', $task) }}">
                                        @csrf
                                        <button class="btn btn-outline-success" type="submit" title="Executar agora"><i class="bi bi-play-fill"></i></button>
                                    </form>
                                    <a class="btn btn-outline-primary" href="{{ route('admin.crons.edit', $task) }}" title="Editar"><i class="bi bi-pencil"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nenhuma tarefa configurada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-5">
        <x-admin.card title="Execucoes recentes" icon="bi-list-check">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $runs->count() }} logs</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Tarefa</th><th>Status</th><th>Duracao</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($runs as $run)
                        <tr>
                            <td data-label="Tarefa">{{ $run->task_slug }}</td>
                            <td data-label="Status"><span class="badge text-bg-light">{{ $run->status }}</span></td>
                            <td data-label="Duracao">{{ $run->duration_ms ? number_format($run->duration_ms / 1000, 2, ',', '.') . 's' : '-' }}</td>
                            <td data-label="Quando">{{ $run->started_at?->format('d/m/Y H:i') ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhuma execucao registrada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
