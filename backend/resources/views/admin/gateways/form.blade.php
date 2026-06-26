@extends('layouts.admin')

@section('title', $gateway->exists ? 'Editar gateway' : 'Novo gateway')

@section('content')
<x-admin.card title="{{ $gateway->exists ? 'Editar gateway' : 'Cadastrar gateway' }}" icon="bi-credit-card-2-front">
    <form class="js-ajax-form" method="post" action="{{ $action }}">
        @csrf
        @if($method === 'put')
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="code">Codigo interno</label>
                <input class="form-control" id="code" name="code" value="{{ old('code', $gateway->code) }}" required>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="name">Nome</label>
                <input class="form-control" id="name" name="name" value="{{ old('name', $gateway->name) }}" required>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label" for="provider">Provedor</label>
                <select class="form-select" id="provider" name="provider" required>
                    @foreach(['mercadopago' => 'Mercado Pago', 'asaas' => 'Asaas', 'pagseguro' => 'PagSeguro', 'pagarme' => 'Pagar.me', 'stripe' => 'Stripe', 'paypal' => 'PayPal', 'pix_proprio' => 'PIX proprio', 'boleto_proprio' => 'Boleto proprio', 'cartao_manual' => 'Cartao manual'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('provider', $gateway->provider) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="environment">Ambiente</label>
                <select class="form-select" id="environment" name="environment">
                    @foreach(['sandbox' => 'Sandbox', 'production' => 'Producao', 'local' => 'Local'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('environment', $gateway->environment) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label" for="sort_order">Ordem</label>
                <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $gateway->sort_order ?? 0) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label d-block">Metodos aceitos</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['pix' => 'PIX', 'boleto' => 'Boleto', 'cartao' => 'Cartao', 'transferencia' => 'Transferencia', 'manual' => 'Manual'] as $value => $label)
                        <label class="form-check">
                            <input class="form-check-input" type="checkbox" name="methods[]" value="{{ $value }}" @checked(in_array($value, old('methods', $gateway->methods ?: []), true))>
                            <span class="form-check-label">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <div class="admin-subpanel">
                    <h2><i class="bi bi-key me-2 admin-tone-primary"></i>Credenciais</h2>
                    <div class="row g-3">
                        @foreach(['access_token' => 'Access token', 'public_key' => 'Public key', 'client_id' => 'Client ID', 'client_secret' => 'Client secret'] as $key => $label)
                            <div class="col-12 col-lg-6">
                                <label class="form-label" for="credential_{{ $key }}">{{ $label }}</label>
                                <input class="form-control" id="credential_{{ $key }}" name="credentials[{{ $key }}]" value="{{ old('credentials.'.$key, $gateway->credentials[$key] ?? '') }}" autocomplete="off">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="admin-subpanel">
                    <h2><i class="bi bi-sliders me-2 admin-tone-primary"></i>Configuracoes operacionais</h2>
                    <div class="row g-3">
                        @foreach(['base_url' => 'Base URL API', 'notification_url' => 'Webhook/Notification URL', 'statement_descriptor' => 'Nome na fatura', 'default_customer_id' => 'Cliente padrao gateway', 'pix_key' => 'Chave PIX propria', 'boleto_url' => 'URL boleto proprio', 'checkout_url' => 'URL checkout externo', 'instructions' => 'Instrucoes'] as $key => $label)
                            <div class="col-12 col-lg-6">
                                <label class="form-label" for="setting_{{ $key }}">{{ $label }}</label>
                                <input class="form-control" id="setting_{{ $key }}" name="settings[{{ $key }}]" value="{{ old('settings.'.$key, $gateway->settings[$key] ?? '') }}">
                            </div>
                        @endforeach
                        <div class="col-12 col-lg-3">
                            <label class="form-label" for="setting_due_days">Vencimento em dias</label>
                            <input class="form-control" id="setting_due_days" name="settings[due_days]" type="number" min="1" value="{{ old('settings.due_days', $gateway->settings['due_days'] ?? 3) }}">
                        </div>
                        <div class="col-12 col-lg-9">
                            <label class="form-label" for="webhook_secret">Segredo do webhook</label>
                            <input class="form-control" id="webhook_secret" name="webhook_secret" value="{{ old('webhook_secret', $gateway->webhook_secret) }}" autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex flex-wrap gap-3">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $gateway->is_active))>
                    <span class="form-check-label">Ativo</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" @checked(old('is_default', $gateway->is_default))>
                    <span class="form-check-label">Gateway padrao</span>
                </label>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('admin.gateways.index') }}">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check2 me-1"></i>Salvar gateway
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
