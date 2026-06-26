@extends('layouts.admin')

@section('title', 'Configuracoes')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <a class="btn btn-primary" href="{{ route('admin.settings.appearance') }}">
            <i class="bi bi-palette me-1"></i>Aparência
        </a>
        <a class="btn btn-outline-primary" href="{{ route('admin.gateways.index') }}">
            <i class="bi bi-credit-card me-1"></i>Gateways
        </a>
    </div>
</div>

<x-admin.card title="Configuracoes Gerais" icon="bi-gear">
    <form class="js-ajax-form" method="post" action="{{ route('admin.settings.general.update') }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="app_name">Nome do Sistema</label>
                <input class="form-control" id="app_name" name="app_name" value="{{ \App\Models\Setting::valueFor('general', 'app_name', config('app.name')) }}" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="company_name">Nome da Empresa</label>
                <input class="form-control" id="company_name" name="company_name" value="{{ \App\Models\Setting::valueFor('general', 'company_name') }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="company_legal_name">Razão Social</label>
                <input class="form-control" id="company_legal_name" name="company_legal_name" value="{{ \App\Models\Setting::valueFor('general', 'company_legal_name') }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="support_whatsapp">WhatsApp de Suporte</label>
                <input class="form-control" id="support_whatsapp" name="support_whatsapp" value="{{ \App\Models\Setting::valueFor('general', 'support_whatsapp') }}">
            </div>
            <div class="col-12">
                <label class="form-label" for="contact_email">Email de Contato</label>
                <input class="form-control" id="contact_email" name="contact_email" type="email" value="{{ \App\Models\Setting::valueFor('general', 'contact_email') }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Salvar Configurações
                </button>
            </div>
        </div>
    </form>
</x-admin.card>

<x-admin.card title="Configuracoes de Sistema" icon="bi-cpu">
    <form class="js-ajax-form" method="post" action="{{ route('admin.settings.system.update') }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="timezone">Fuso Horário</label>
                <select class="form-select" id="timezone" name="timezone">
                    @foreach(['America/Sao_Paulo' => 'São Paulo', 'America/New_York' => 'New York', 'America/Los_Angeles' => 'Los Angeles', 'Europe/London' => 'London', 'Asia/Tokyo' => 'Tokyo'] as $value => $label)
                        <option value="{{ $value }}" @selected(\App\Models\Setting::valueFor('system', 'timezone', config('app.timezone')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="locale">Idioma</label>
                <select class="form-select" id="locale" name="locale">
                    @foreach(['pt_BR' => 'Português (Brasil)', 'en' => 'English', 'es' => 'Español'] as $value => $label)
                        <option value="{{ $value }}" @selected(\App\Models\Setting::valueFor('system', 'locale', config('app.locale')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="maintenance_mode">Modo de Manutenção</label>
                <select class="form-select" id="maintenance_mode" name="maintenance_mode">
                    <option value="0" @selected(!\App\Models\Setting::valueFor('system', 'maintenance_mode', false))>Desativado</option>
                    <option value="1" @selected(\App\Models\Setting::valueFor('system', 'maintenance_mode', false))>Ativado</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Salvar Configurações
                </button>
            </div>
        </div>
    </form>
</x-admin.card>

<x-admin.card title="Configuracoes de Email" icon="bi-envelope">
    <form class="js-ajax-form" method="post" action="{{ route('admin.settings.email.update') }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_host">Servidor SMTP</label>
                <input class="form-control" id="mail_host" name="mail_host" value="{{ \App\Models\Setting::valueFor('email', 'mail_host', config('mail.host')) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_port">Porta SMTP</label>
                <input class="form-control" id="mail_port" name="mail_port" type="number" value="{{ \App\Models\Setting::valueFor('email', 'mail_port', config('mail.port')) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_username">Usuário SMTP</label>
                <input class="form-control" id="mail_username" name="mail_username" value="{{ \App\Models\Setting::valueFor('email', 'mail_username', config('mail.username')) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_password">Senha SMTP</label>
                <input class="form-control" id="mail_password" name="mail_password" type="password" value="{{ \App\Models\Setting::valueFor('email', 'mail_password', config('mail.password')) }}">
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_encryption">Criptografia</label>
                <select class="form-select" id="mail_encryption" name="mail_encryption">
                    <option value="tls" @selected(\App\Models\Setting::valueFor('email', 'mail_encryption', config('mail.encryption')) === 'tls')">TLS</option>
                    <option value="ssl" @selected(\App\Models\Setting::valueFor('email', 'mail_encryption', config('mail.encryption')) === 'ssl')">SSL</option>
                    <option value="" @selected(empty(\App\Models\Setting::valueFor('email', 'mail_encryption', config('mail.encryption'))))>Nenhuma</option>
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="mail_from_address">Email de Origem</label>
                <input class="form-control" id="mail_from_address" name="mail_from_address" type="email" value="{{ \App\Models\Setting::valueFor('email', 'mail_from_address', config('mail.from.address')) }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Salvar Configurações
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="testEmail()">
                    <i class="bi bi-send me-1"></i>Testar Email
                </button>
            </div>
        </div>
    </form>
</x-admin.card>

@push('scripts')
<script>
function testEmail() {
    notify({ status: 'info', message: 'Funcionalidade de teste de email em desenvolvimento.' });
}
</script>
@endpush
@endsection
