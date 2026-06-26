@extends('layouts.admin')

@section('title', 'Integracoes e API')

@section('content')
@php
    $statusCards = [
        ['Mercado Pago', $mercadoPagoConfigured, 'PIX, cartao, boleto e webhooks', 'bi-credit-card'],
        ['Evolution GO', $evolutionConfigured, 'WhatsApp transacional por templates', 'bi-whatsapp'],
        ['SMTP/PHPMailer', $smtpConfigured, 'Fila, templates e logs de envio', 'bi-envelope-check'],
        ['Gateways', $gateways->where('is_active', true)->isNotEmpty(), $gateways->count().' provedores cadastrados', 'bi-credit-card-2-front'],
        ['Cron interno', $cronTasks->where('is_active', true)->isNotEmpty(), $cronTasks->count().' tarefas configuradas', 'bi-clock-history'],
        ['OpenAPI', true, 'Documentacao REST v1 em docs/openapi.yaml', 'bi-braces'],
    ];
@endphp
<div class="responsive-grid metrics-grid">
    @foreach($statusCards as [$label, $ok, $hint, $icon])
        <x-admin.info-box
            :title="$label"
            value="{{ $ok ? 'Configurado' : 'Pendente' }}"
            :icon="$icon"
            variant="{{ $ok ? 'success' : 'warning' }}"
            description="{{ $hint }}"
        />
    @endforeach
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-5">
        <x-admin.card title="Endpoints operacionais" icon="bi-braces" class="h-100">
            <div class="endpoint-list">
                <div><span>API v1</span><code>{{ url('/api/v1') }}</code></div>
                <div><span>Orcamento publico</span><code>{{ url('/api/v1/public/orcamentos') }}</code></div>
                <div><span>Webhook Mercado Pago</span><code>{{ url('/api/webhooks/mercadopago') }}</code></div>
                <div><span>Webhook dinamico</span><code>{{ url('/api/webhooks/{gateway}') }}</code></div>
                <div><span>Webhook Evolution</span><code>{{ url('/api/webhooks/evolution') }}</code></div>
                <div><span>Formularios publicos</span><code>{{ url('/api/v1/public/formularios/{tipo}') }}</code></div>
                <div><span>Calendario publico</span><code>{{ url('/api/v1/public/calendario') }}</code></div>
                <div><span>OpenAPI</span><code>docs/openapi.yaml</code></div>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-7">
        <x-admin.card title="Configuracoes relacionadas" icon="bi-sliders" class="h-100">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $settings->flatten(1)->count() }} registros</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Grupo</th><th>Chave</th><th>Valor</th><th>Publica</th></tr></thead>
                    <tbody>
                    @forelse($settings as $group => $items)
                        @foreach($items as $setting)
                            <tr>
                                <td data-label="Grupo">{{ $group }}</td>
                                <td data-label="Chave">{{ $setting->key }}</td>
                                <td data-label="Valor">{{ \Illuminate\Support\Str::limit((string) ($setting->value['value'] ?? ''), 60) }}</td>
                                <td data-label="Publica">{{ $setting->is_public ? 'Sim' : 'Nao' }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhuma configuracao de integracao cadastrada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-6">
        <x-admin.card title="Gateways de pagamento" icon="bi-credit-card-2-front">
            <x-slot:tools>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.gateways.index') }}">
                    <i class="bi bi-gear me-1"></i>Gerenciar
                </a>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Gateway</th><th>Provedor</th><th>Status</th><th>Metodos</th></tr></thead>
                    <tbody>
                    @forelse($gateways as $gateway)
                        <tr>
                            <td data-label="Gateway">
                                <strong>{{ $gateway->name }}</strong>
                                <div class="small text-muted">{{ $gateway->code }} {{ $gateway->is_default ? '- padrao' : '' }}</div>
                            </td>
                            <td data-label="Provedor">{{ $gateway->provider }}</td>
                            <td data-label="Status"><span class="badge {{ $gateway->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $gateway->is_active ? 'Ativo' : 'Inativo' }}</span></td>
                            <td data-label="Metodos">{{ implode(', ', $gateway->methods ?: []) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum gateway cadastrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-6">
        <x-admin.card title="Central de cron interno" icon="bi-clock-history">
            <x-slot:tools>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.crons.index') }}">
                    <i class="bi bi-gear me-1"></i>Gerenciar
                </a>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Tarefa</th><th>Frequencia</th><th>Status</th><th>Proxima</th></tr></thead>
                    <tbody>
                    @forelse($cronTasks as $task)
                        <tr>
                            <td data-label="Tarefa">
                                <strong>{{ $task->name }}</strong>
                                <div class="small text-muted">{{ $task->command }}</div>
                            </td>
                            <td data-label="Frequencia">{{ $task->frequency_minutes }} min</td>
                            <td data-label="Status"><span class="badge {{ $task->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $task->is_active ? $task->status : 'inativa' }}</span></td>
                            <td data-label="Proxima">{{ $task->next_run_at?->format('d/m/Y H:i') ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhuma tarefa configurada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-6">
        <x-admin.card title="Webhooks recebidos" icon="bi-arrow-left-right">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $webhooks->count() }} eventos</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Provedor</th><th>Evento</th><th>Status</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($webhooks as $log)
                        <tr>
                            <td data-label="Provedor">{{ $log->provider }}</td>
                            <td data-label="Evento">{{ $log->event_type ?: '-' }}</td>
                            <td data-label="Status"><span class="badge text-bg-light">{{ $log->status }}</span></td>
                            <td data-label="Quando">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum webhook recebido.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
    <div class="col-xl-6">
        <x-admin.card title="Logs de notificacao" icon="bi-bell">
            <x-slot:tools>
                <span class="badge text-bg-light">{{ $notificationLogs->count() }} envios</span>
            </x-slot:tools>
            <div class="table-responsive responsive-table">
                <table class="table align-middle">
                    <thead><tr><th>Canal</th><th>Destino</th><th>Status</th><th>Quando</th></tr></thead>
                    <tbody>
                    @forelse($notificationLogs as $log)
                        <tr>
                            <td data-label="Canal">{{ $log->channel }}</td>
                            <td data-label="Destino">{{ $log->recipient }}</td>
                            <td data-label="Status"><span class="badge text-bg-light">{{ $log->status }}</span></td>
                            <td data-label="Quando">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nenhum envio registrado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection
