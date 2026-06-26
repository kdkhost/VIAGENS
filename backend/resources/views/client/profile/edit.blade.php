@extends('layouts.client')

@section('title', 'Meu Perfil')

@section('content')
<div class="row g-3">
    {{-- Dados pessoais --}}
    <div class="col-lg-7">
        <div class="premium-card p-4">
            <h2 class="h5 fw-bold mb-4"><i class="bi bi-person text-primary me-2"></i>Dados Pessoais</h2>

            <form class="js-ajax-form" method="post" action="{{ route('client.profile.update') }}" enctype="multipart/form-data" data-reload-on-success="true" data-reload-delay="600">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img src="{{ $customer->avatar ? asset('storage/' . $customer->avatar) : asset('assets/img/avatar.png') }}" 
                                 id="avatar-preview" 
                                 class="rounded-circle object-fit-cover shadow-sm" 
                                 width="120" height="120" alt="Avatar">
                            <div id="avatar-dropzone" class="dropzone ajax-upload-zone" data-field-name="avatar" style="display: none;">
                                <div class="dz-message"></div>
                            </div>
                            <label for="avatar" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 cursor-pointer shadow" style="cursor: pointer;" title="Alterar foto">
                                <i class="bi bi-camera"></i>
                            </label>
                            <input type="hidden" name="avatar" id="avatar" value="{{ $customer->avatar }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="name">Nome completo</label>
                        <input class="form-control" id="name" name="name" type="text" value="{{ $customer->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ $customer->email }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="whatsapp">WhatsApp</label>
                        <input class="form-control" id="whatsapp" name="whatsapp" type="text" value="{{ $customer->whatsapp }}" data-mask="whatsapp">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="document">CPF / CNPJ</label>
                        <input class="form-control" id="document" name="document" type="text" value="{{ $customer->document }}" data-mask="document">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="birth_date">Data de nascimento</label>
                        <input class="form-control" id="birth_date" name="birth_date" type="text" value="{{ $customer->birth_date?->format('Y-m-d') }}" data-mask="date">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="zip_code">CEP</label>
                        <input class="form-control" id="zip_code" name="zip_code" type="text" value="{{ $customer->zip_code }}" data-mask="cep">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="address">Endereço</label>
                        <input class="form-control" id="address" name="address" type="text" value="{{ $customer->address }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="number">Número</label>
                        <input class="form-control" id="number" name="number" type="text" value="{{ $customer->number }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="district">Bairro</label>
                        <input class="form-control" id="district" name="district" type="text" value="{{ $customer->district }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="city">Cidade</label>
                        <input class="form-control" id="city" name="city" type="text" value="{{ $customer->city }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="state">UF</label>
                        <input class="form-control" id="state" name="state" type="text" maxlength="2" value="{{ $customer->state }}">
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check-lg me-2"></i>Salvar alterações
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Alterar senha + status da conta --}}
    <div class="col-lg-5">
        <div class="premium-card p-4 mb-3">
            <h2 class="h5 fw-bold mb-4"><i class="bi bi-shield-lock text-primary me-2"></i>Alterar Senha</h2>

            <form class="js-ajax-form" method="post" action="{{ route('client.profile.password') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" for="current_password">Senha atual</label>
                    <input class="form-control" id="current_password" name="current_password" type="password" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Nova senha</label>
                    <input class="form-control" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirmation">Confirmar nova senha</label>
                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>

                <button class="btn btn-outline-primary w-100" type="submit">
                    <i class="bi bi-key me-2"></i>Alterar senha
                </button>
            </form>
        </div>

        <div class="premium-card p-4">
            <h3 class="h6 fw-bold mb-3">Informações da conta</h3>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Status</span>
                    <span class="badge text-bg-success">{{ ucfirst($customer->status ?? 'ativo') }}</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Cliente desde</span>
                    <strong>{{ $customer->created_at->format('d/m/Y') }}</strong>
                </li>
                <li class="d-flex justify-content-between py-2">
                    <span class="text-muted">Último acesso</span>
                    <strong>{{ $customer->last_login_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const zipCodeInput = document.getElementById('zip_code');
        
        if (zipCodeInput) {
            zipCodeInput.addEventListener('keyup', function(e) {
                let cep = this.value.replace(/\D/g, '');
                if (cep.length === 8) {
                    fetch(`https://viacep.com.br/ws/${cep}/json/`)
                        .then(response => response.json())
                        .then(data => {
                            if (!data.erro) {
                                document.getElementById('address').value = data.logradouro || '';
                                document.getElementById('district').value = data.bairro || '';
                                document.getElementById('city').value = data.localidade || '';
                                document.getElementById('state').value = data.uf || '';
                                
                                document.getElementById('number').focus();
                            }
                        })
                        .catch(err => console.error('Erro ao buscar CEP:', err));
                }
            });
        }

        // Avatar upload com Dropzone
        const avatarDropzone = document.querySelector('#avatar-dropzone');
        const avatarLabel = document.querySelector('label[for="avatar"]');
        const avatarPreview = document.getElementById('avatar-preview');
        const avatarInput = document.getElementById('avatar');

        if (avatarDropzone && avatarLabel) {
            avatarLabel.addEventListener('click', function(e) {
                e.preventDefault();
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.accept = 'image/*';
                fileInput.onchange = function() {
                    if (this.files && this.files[0]) {
                        const formData = new FormData();
                        formData.append('file', this.files[0]);
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

                        avatarPreview.style.opacity = '0.5';
                        
                        fetch('/cliente/upload-avatar', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success' && data.data?.path) {
                                avatarInput.value = data.data.path;
                                avatarPreview.src = '/storage/' + data.data.path;
                                avatarPreview.style.opacity = '1';
                            } else {
                                alert('Erro ao fazer upload da imagem.');
                                avatarPreview.style.opacity = '1';
                            }
                        })
                        .catch(err => {
                            console.error('Erro:', err);
                            alert('Erro ao fazer upload da imagem.');
                            avatarPreview.style.opacity = '1';
                        });
                    }
                };
                fileInput.click();
            });
        }
    });
</script>
@endsection
