import './bootstrap';
import 'summernote/dist/summernote-lite.css';
import 'bootstrap';
import 'admin-lte/dist/js/adminlte.js';
import $ from 'jquery';
import Swal from 'sweetalert2';
import toastr from 'toastr';
import Toastify from 'toastify-js';
import Inputmask from 'inputmask';
import Dropzone from 'dropzone';
import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/l10n/pt.js';
import Chart from 'chart.js/auto';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

window.$ = window.jQuery = $;
window.Swal = Swal;
window.toastr = toastr;
window.Toastify = Toastify;
window.Chart = Chart;
window.FullCalendar = { Calendar, dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin };
window.Dropzone = Dropzone;
Dropzone.autoDiscover = false;

if (typeof $.now !== 'function') {
    $.now = Date.now;
}

const InputmaskFactory = typeof Inputmask === 'function' ? Inputmask : Inputmask?.default;

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

if (csrf) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 4200,
};

const notify = (payload) => {
    const status = payload?.status || 'info';
    const message = payload?.message || 'Operacao concluida.';
    const map = { success: 'success', error: 'error', warning: 'warning', info: 'info' };
    toastr[map[status] || 'info'](message);
};

const requestJson = async (url, options = {}) => {
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
            ...(options.headers || {}),
        },
        credentials: 'same-origin',
        ...options,
    });
    const payload = await response.json().catch(() => ({ status: 'error', message: 'Resposta invalida do servidor.', errors: [] }));

    if (!response.ok || payload.status === 'error') {
        notify(payload);
        throw payload;
    }

    notify(payload);
    return payload;
};

const normalizeLocalUrl = (value) => {
    if (!value || typeof value !== 'string') {
        return value;
    }

    try {
        const url = new URL(value, window.location.origin);
        if (['127.0.0.1', 'localhost', window.location.hostname].includes(url.hostname)) {
            return `${url.pathname}${url.search}${url.hash}`;
        }
    } catch (_error) {
        return value;
    }

    return value;
};

const escapeHtml = (value) => String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const themeKey = 'role-carioca-admin-theme';
const validTheme = (theme) => ['light', 'dark'].includes(theme) ? theme : 'light';

const applyTheme = (theme, persist = true) => {
    const normalized = validTheme(theme);
    document.documentElement.dataset.bsTheme = normalized;
    document.documentElement.style.colorScheme = normalized;
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', normalized === 'dark' ? '#0f172a' : '#0f766e');

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const icon = button.querySelector('i');
        button.setAttribute('aria-pressed', normalized === 'dark' ? 'true' : 'false');
        button.setAttribute('title', normalized === 'dark' ? 'Alternar para tema claro' : 'Alternar para tema escuro');
        button.setAttribute('aria-label', normalized === 'dark' ? 'Alternar para tema claro' : 'Alternar para tema escuro');

        if (icon) {
            icon.classList.toggle('bi-sun', normalized === 'dark');
            icon.classList.toggle('bi-moon-stars', normalized !== 'dark');
        }
    });

    if (persist) {
        localStorage.setItem(themeKey, normalized);
    }

    window.requestAnimationFrame(() => window.RoleCariocaRefreshCharts?.());

    // Recriar Summernote com o novo tema
    if (typeof $ !== 'undefined' && $('.summernote').length > 0) {
        $('.summernote').each(function() {
            const $el = $(this);
            const content = $el.summernote('code');
            $el.summernote('destroy');
            $el.summernote({ 
                height: 180, 
                lang: 'pt-BR', 
                toolbar: [['style', ['bold', 'italic', 'underline']], ['para', ['ul', 'ol', 'paragraph']], ['insert', ['link']], ['view', ['codeview']]] 
            });
            $el.summernote('code', content);
        });
    }

    return normalized;
};

const setupTheme = () => {
    const legacyStored = localStorage.getItem('theme');
    if (!localStorage.getItem(themeKey) && ['light', 'dark'].includes(legacyStored)) {
        localStorage.setItem(themeKey, legacyStored);
        localStorage.removeItem('theme');
    }

    const stored = localStorage.getItem(themeKey);
    applyTheme(stored || document.documentElement.dataset.bsTheme || 'light', Boolean(stored));

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', async () => {
            const nextTheme = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);

            if (!button.dataset.themeUrl) {
                return;
            }

            try {
                await requestJson(button.dataset.themeUrl, {
                    method: 'POST',
                    body: JSON.stringify({ theme: nextTheme }),
                });
            } catch (_error) {
                // O tema local continua aplicado mesmo se a persistencia remota falhar.
            }
        });
    });
};

const setupSidebarListener = () => {
    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-lte-toggle="sidebar"]');
        if (toggle) {
            event.preventDefault();
            const body = document.body;
            if (window.innerWidth >= 992) {
                body.classList.toggle('sidebar-collapse');
            } else {
                if (body.classList.contains('sidebar-open')) {
                    body.classList.remove('sidebar-open');
                    body.classList.add('sidebar-collapse');
                } else {
                    body.classList.add('sidebar-open');
                    body.classList.remove('sidebar-collapse');
                }
            }
        }
    });
};


const moneyMask = (value) => {
    const cents = value.replace(/\D/g, '').padStart(3, '0');
    const amount = Number(cents) / 100;
    return amount.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
};

const documentMask = (value) => {
    const digits = value.replace(/\D/g, '').slice(0, 14);
    if (digits.length <= 11) {
        return digits
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    }

    return digits
        .replace(/^(\d{2})(\d)/, '$1.$2')
        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
        .replace(/\.(\d{3})(\d)/, '.$1/$2')
        .replace(/(\d{4})(\d{1,2})$/, '$1-$2');
};

const phoneMask = (value) => {
    const digits = value.replace(/\D/g, '').slice(0, 13).replace(/^55/, '');
    if (digits.length <= 10) {
        return digits.replace(/^(\d{2})(\d)/, '+55 ($1) $2').replace(/(\d{4})(\d)/, '$1-$2');
    }

    return digits.replace(/^(\d{2})(\d)/, '+55 ($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
};

const masks = {
    document: documentMask,
    cpf: documentMask,
    cnpj: documentMask,
    phone: phoneMask,
    celular: phoneMask,
    whatsapp: phoneMask,
    cep: (value) => value.replace(/\D/g, '').slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'),
    money: moneyMask,
    percent: (value) => value.replace(/[^\d,]/g, '').replace(/^(\d{2})(\d)/, '$1,$2').slice(0, 6),
    pix: (value) => value.slice(0, 120),
    card: (value) => value.replace(/\D/g, '').slice(0, 16).replace(/(\d{4})(?=\d)/g, '$1 '),
    placa: (value) => value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 7),
    rg: (value) => value.toUpperCase().replace(/[^0-9X]/g, '').slice(0, 12),
    passaporte: (value) => value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 12),
};

const applyMasks = (root = document) => {
    root.querySelectorAll('[data-mask]').forEach((input) => {
        const type = input.dataset.mask;
        if (['date', 'datetime', 'hora', 'time'].includes(type)) {
            const mode = type === 'datetime' ? { enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true } : type === 'hora' || type === 'time' ? { enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true } : { dateFormat: 'Y-m-d' };
            flatpickr(input, { locale: Portuguese, allowInput: true, ...mode });
            return;
        }

        input.addEventListener('input', () => {
            input.value = masks[type] ? masks[type](input.value) : input.value;
        });
    });

    if (typeof InputmaskFactory === 'function') {
        InputmaskFactory().mask(root.querySelectorAll('[data-inputmask]'));
    }
};

const wireViaCep = () => {
    document.querySelectorAll('[data-mask="cep"]').forEach((input) => {
        input.addEventListener('blur', async () => {
            const cep = input.value.replace(/\D/g, '');
            if (cep.length !== 8) {
                return;
            }

            const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
            const data = await response.json();
            if (data.erro) {
                toastr.warning('CEP nao encontrado.');
                return;
            }

            const form = input.closest('form') || document;
            const map = { endereco: data.logradouro, bairro: data.bairro, cidade: data.localidade, uf: data.uf, estado: data.uf };
            Object.entries(map).forEach(([name, value]) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (field && !field.value) {
                    field.value = value;
                }
            });
        });
    });
};

const ajaxForms = () => {
    document.querySelectorAll('form.js-ajax-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const submit = form.querySelector('[type="submit"]');
            submit?.setAttribute('disabled', 'disabled');

            try {
                const formData = new FormData(form);
                const declaredMethod = (formData.get('_method') || form.method || 'POST').toString().toUpperCase();
                const transportMethod = form.method.toUpperCase() === 'POST' && formData.has('_method') ? 'POST' : declaredMethod;
                const payload = await requestJson(form.action, { method: transportMethod, body: formData });
                if (payload.data?.reset_url) {
                    await Swal.fire({
                        title: 'Link de recuperacao',
                        html: `<p class="text-start">Use este link para testar a redefinicao de senha:</p><a class="text-break" href="${payload.data.reset_url}">${payload.data.reset_url}</a>`,
                        icon: 'info',
                        confirmButtonText: 'Entendi',
                    });
                }
                if (payload.data?.redirect) {
                    window.location.href = normalizeLocalUrl(payload.data.redirect);
                    return;
                }
                if (form.dataset.reloadOnSuccess === 'true') {
                    const delay = Number(form.dataset.reloadDelay || 650);
                    window.setTimeout(() => window.location.reload(), delay);
                    return;
                }
                form.dispatchEvent(new CustomEvent('ajax:success', { detail: payload }));
            } catch (error) {
                form.dispatchEvent(new CustomEvent('ajax:error', { detail: error }));
            } finally {
                submit?.removeAttribute('disabled');
            }
        });
    });
};

const confirmDeletes = () => {
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-confirm-delete]');
        if (!button) {
            return;
        }

        event.preventDefault();
        const confirmation = await Swal.fire({
            title: 'Confirmar exclusao',
            text: button.dataset.confirmDelete || 'Esta acao nao podera ser desfeita.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
        });

        if (!confirmation.isConfirmed) {
            return;
        }

        await requestJson(button.dataset.url || button.href, { method: 'DELETE' });
        if (button.dataset.deleteRedirect) {
            window.location.href = normalizeLocalUrl(button.dataset.deleteRedirect);
            return;
        }
        button.dispatchEvent(new CustomEvent('delete:success', { bubbles: true }));
    });
};

const moduleCrud = () => {
    const shell = document.querySelector('[data-module-list], [data-module-crud]');
    if (!shell) {
        return;
    }

    const form = shell.querySelector('#record-form');
    const table = shell.querySelector('#records-table tbody');
    const endpoint = shell.dataset.endpoint;
    const storeUrl = shell.dataset.store;
    const searchForm = shell.querySelector('[data-module-search-form]');
    let editUrl = null;

    const renderRows = (records) => {
        if (!table) {
            return;
        }

        table.innerHTML = records.map((record) => {
            const recordData = record.data || {};
            const recordImage = recordData.imagem || null;
            const recordImages = recordData.imagens || [];
            let imageUrl = null;
            
            if (recordImage) {
                imageUrl = `/storage/${recordImage}`;
            } else if (Array.isArray(recordImages) && recordImages.length > 0) {
                imageUrl = `/storage/${recordImages[0]}`;
            }

            const imageHtml = imageUrl 
                ? `<img src="${imageUrl}" alt="${escapeHtml(record.title)}" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">`
                : `<div class="rounded d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 48px; height: 48px;"><i class="bi bi-image text-muted"></i></div>`;

            return `
            <tr>
                <td data-label="Imagem">${imageHtml}</td>
                <td data-label="Registro"><strong>${escapeHtml(record.title)}</strong><div class="small text-muted">${escapeHtml(record.code || '')}</div></td>
                <td data-label="Status"><span class="badge text-bg-light">${escapeHtml(record.status)}</span></td>
                <td data-label="Valor">${record.amount ? Number(record.amount).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : '-'}</td>
                <td data-label="Atualizado">${new Date(record.updated_at).toLocaleString('pt-BR')}</td>
                <td data-label="Acoes" class="text-end">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Acoes do registro">
                        <a class="btn btn-outline-secondary" href="${shell.dataset.base}/${record.id}" title="Visualizar"><i class="bi bi-eye"></i></a>
                        <a class="btn btn-outline-primary" href="${shell.dataset.base}/${record.id}/editar" title="Editar"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-outline-danger" type="button" data-confirm-delete data-url="${shell.dataset.base}/${record.id}" title="Excluir"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
        `}).join('');
    };

    const load = async (params = new URLSearchParams()) => {
        if (!endpoint) {
            return;
        }

        const url = params.toString() ? `${endpoint}?${params}` : endpoint;
        const payload = await requestJson(url);
        renderRows(payload.data.records.data);
    };

    searchForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        await load(new URLSearchParams(new FormData(searchForm)));
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(form).entries());
        const payload = await requestJson(editUrl || storeUrl, {
            method: editUrl ? 'PUT' : 'POST',
            body: JSON.stringify(data),
        });
        form.reset();
        editUrl = null;
        shell.querySelector('[data-form-title]').textContent = 'Novo registro';
        await load();
        form.dispatchEvent(new CustomEvent('ajax:success', { detail: payload }));
    });

    shell.addEventListener('click', (event) => {
        const button = event.target.closest('[data-edit]');
        if (!button) {
            return;
        }

        const record = JSON.parse(button.dataset.edit);
        editUrl = `${shell.dataset.base}/${record.id}`;
        Object.entries(record.data || {}).forEach(([key, value]) => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = value ?? '';
            }
        });
        const status = form.querySelector('[name="status"]');
        if (status) {
            status.value = record.status;
        }
        shell.querySelector('[data-form-title]').textContent = 'Editar registro';
    });

    shell.addEventListener('delete:success', load);
    load();
};

const uploadZone = () => {
    const element = document.querySelector('#upload-dropzone');
    if (!element) {
        return;
    }
    const progress = document.querySelector('[data-upload-progress]');
    const bar = document.querySelector('[data-upload-bar]');
    const percentLabel = document.querySelector('[data-upload-percent]');
    const titleLabel = document.querySelector('[data-upload-label]');
    const timeLabel = document.querySelector('[data-upload-time]');
    let startedAt = null;

    const setProgress = (file, percent) => {
        const safePercent = Math.max(0, Math.min(100, Number(percent) || 0));
        progress?.classList.remove('d-none');
        if (bar) {
            bar.style.width = `${safePercent}%`;
            bar.setAttribute('aria-valuenow', String(Math.round(safePercent)));
        }
        if (percentLabel) {
            percentLabel.textContent = `${Math.round(safePercent)}%`;
        }
        if (titleLabel) {
            titleLabel.textContent = file?.name ? `Enviando ${file.name}` : 'Enviando arquivo';
        }
        if (timeLabel && startedAt && safePercent > 0) {
            const elapsed = (Date.now() - startedAt) / 1000;
            const remaining = Math.max(0, (elapsed / safePercent) * (100 - safePercent));
            timeLabel.textContent = safePercent >= 100 ? 'Processando arquivo...' : `Tempo restante aproximado: ${Math.ceil(remaining)}s`;
        }
    };

    new Dropzone(element, {
        url: element.dataset.url,
        paramName: 'file',
        maxFilesize: 20,
        headers: csrf ? { 'X-CSRF-TOKEN': csrf } : {},
        acceptedFiles: 'image/*,application/pdf,video/mp4,video/quicktime,.doc,.docx,.xls,.xlsx',
        dictDefaultMessage: 'Arraste arquivos aqui ou clique para selecionar.',
        init() {
            this.on('addedfile', (file) => {
                startedAt = Date.now();
                setProgress(file, 0);
            });
            this.on('uploadprogress', (file, percent) => setProgress(file, percent));
            this.on('success', (_file, response) => {
                setProgress(_file, 100);
                notify(response);
                if (element.dataset.redirect) {
                    window.setTimeout(() => {
                        window.location.href = element.dataset.redirect;
                    }, 700);
                    return;
                }
                window.setTimeout(() => window.location.reload(), 700);
            });
            this.on('error', (_file, response) => {
                progress?.classList.add('d-none');
                notify(typeof response === 'string' ? { status: 'error', message: response } : response);
            });
        },
    });
};

const moduleImageUpload = () => {
    const element = document.querySelector('#imagem-dropzone');
    if (!element) {
        return;
    }
    
    const progress = element.parentElement.querySelector('[data-upload-progress]');
    const bar = progress?.querySelector('[data-upload-bar]');
    const percentLabel = progress?.querySelector('[data-upload-percent]');
    const titleLabel = progress?.querySelector('[data-upload-label]');
    const timeLabel = progress?.querySelector('[data-upload-time]');
    const hiddenInput = document.getElementById('imagem_path');
    let startedAt = null;

    const setProgress = (file, percent) => {
        const safePercent = Math.max(0, Math.min(100, Number(percent) || 0));
        progress?.classList.remove('d-none');
        if (bar) {
            bar.style.width = `${safePercent}%`;
            bar.setAttribute('aria-valuenow', String(Math.round(safePercent)));
        }
        if (percentLabel) {
            percentLabel.textContent = `${Math.round(safePercent)}%`;
        }
        if (titleLabel) {
            titleLabel.textContent = file?.name ? `Enviando ${file.name}` : 'Enviando imagem';
        }
        if (timeLabel && startedAt && safePercent > 0) {
            const elapsed = (Date.now() - startedAt) / 1000;
            const remaining = Math.max(0, (elapsed / safePercent) * (100 - safePercent));
            timeLabel.textContent = safePercent >= 100 ? 'Processando imagem...' : `Tempo restante aproximado: ${Math.ceil(remaining)}s`;
        }
    };

    new Dropzone(element, {
        url: '/admin/modules/upload-image',
        paramName: 'file',
        maxFilesize: 5,
        maxFiles: 1,
        headers: csrf ? { 'X-CSRF-TOKEN': csrf } : {},
        acceptedFiles: 'image/*',
        dictDefaultMessage: '',
        dictMaxFilesExceeded: 'Apenas uma imagem é permitida',
        dictFileTooBig: 'A imagem é muito grande ({{filesize}}MB). Máximo: {{maxFilesize}}MB.',
        autoProcessQueue: true,
        init() {
            this.on('addedfile', (file) => {
                startedAt = Date.now();
                setProgress(file, 0);
                
                // Remover arquivo anterior se existir
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });
            this.on('uploadprogress', (file, percent) => setProgress(file, percent));
            this.on('success', (_file, response) => {
                setProgress(_file, 100);
                if (response.status === 'success' && response.data?.path) {
                    if (hiddenInput) {
                        hiddenInput.value = response.data.path;
                    }
                    // Mostrar preview
                    const preview = document.createElement('div');
                    preview.className = 'mt-2 position-relative';
                    preview.innerHTML = `
                        <img src="/storage/${response.data.path}" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" data-remove-image>
                            <i class="bi bi-x-lg"></i>
                        </button>
                    `;
                    element.parentElement.appendChild(preview);
                    
                    preview.querySelector('[data-remove-image]').addEventListener('click', () => {
                        this.removeFile(_file);
                        preview.remove();
                        if (hiddenInput) hiddenInput.value = '';
                    });
                    
                    notify(response);
                } else {
                    notify({ status: 'error', message: 'Erro ao fazer upload da imagem.' });
                }
            });
            this.on('error', (_file, response) => {
                progress?.classList.add('d-none');
                notify(typeof response === 'string' ? { status: 'error', message: response } : response);
            });
            this.on('removedfile', (file) => {
                if (hiddenInput) hiddenInput.value = '';
            });
        },
    });
};

const bannerImageUpload = () => {
    const desktopDropzone = document.querySelector('#desktop-dropzone');
    const mobileDropzone = document.querySelector('#mobile-dropzone');
    
    if (!desktopDropzone && !mobileDropzone) {
        return;
    }

    const setupDropzone = (element, fieldName, hiddenInputId) => {
        if (!element) return;
        
        const progress = element.parentElement.querySelector('[data-upload-progress]');
        const bar = progress?.querySelector('[data-upload-bar]');
        const percentLabel = progress?.querySelector('[data-upload-percent]');
        const titleLabel = progress?.querySelector('[data-upload-label]');
        const timeLabel = progress?.querySelector('[data-upload-time]');
        const hiddenInput = document.getElementById(hiddenInputId);
        let startedAt = null;

        const setProgress = (file, percent) => {
            const safePercent = Math.max(0, Math.min(100, Number(percent) || 0));
            progress?.classList.remove('d-none');
            if (bar) {
                bar.style.width = `${safePercent}%`;
                bar.setAttribute('aria-valuenow', String(Math.round(safePercent)));
            }
            if (percentLabel) {
                percentLabel.textContent = `${Math.round(safePercent)}%`;
            }
            if (titleLabel) {
                titleLabel.textContent = file?.name ? `Enviando ${file.name}` : 'Enviando imagem';
            }
            if (timeLabel && startedAt && safePercent > 0) {
                const elapsed = (Date.now() - startedAt) / 1000;
                const remaining = Math.max(0, (elapsed / safePercent) * (100 - safePercent));
                timeLabel.textContent = safePercent >= 100 ? 'Processando imagem...' : `Tempo restante aproximado: ${Math.ceil(remaining)}s`;
            }
        };

        new Dropzone(element, {
            url: '/admin/site/banners/upload-image',
            paramName: 'file',
            maxFilesize: 5,
            maxFiles: 1,
            headers: csrf ? { 'X-CSRF-TOKEN': csrf } : {},
            acceptedFiles: 'image/*',
            dictDefaultMessage: '',
            dictMaxFilesExceeded: 'Apenas uma imagem é permitida',
            dictFileTooBig: 'A imagem é muito grande ({{filesize}}MB). Máximo: {{maxFilesize}}MB.',
            autoProcessQueue: true,
            init() {
                this.on('addedfile', (file) => {
                    startedAt = Date.now();
                    setProgress(file, 0);
                    
                    if (this.files.length > 1) {
                        this.removeFile(this.files[0]);
                    }
                });
                this.on('uploadprogress', (file, percent) => setProgress(file, percent));
                this.on('success', (_file, response) => {
                    setProgress(_file, 100);
                    if (response.status === 'success' && response.data?.path) {
                        if (hiddenInput) {
                            hiddenInput.value = response.data.path;
                        }
                        const preview = document.createElement('div');
                        preview.className = 'mt-2 position-relative';
                        preview.innerHTML = `
                            <img src="/storage/${response.data.path}" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" data-remove-image>
                                <i class="bi bi-x-lg"></i>
                            </button>
                        `;
                        element.parentElement.appendChild(preview);
                        
                        preview.querySelector('[data-remove-image]').addEventListener('click', () => {
                            this.removeFile(_file);
                            preview.remove();
                            if (hiddenInput) hiddenInput.value = '';
                        });
                        
                        notify(response);
                    } else {
                        notify({ status: 'error', message: 'Erro ao fazer upload da imagem.' });
                    }
                });
                this.on('error', (_file, response) => {
                    progress?.classList.add('d-none');
                    notify(typeof response === 'string' ? { status: 'error', message: response } : response);
                });
                this.on('removedfile', (file) => {
                    if (hiddenInput) hiddenInput.value = '';
                });
            },
        });
    };

    setupDropzone(desktopDropzone, 'image_path', 'image_path');
    setupDropzone(mobileDropzone, 'mobile_image_path', 'mobile_image_path');
};

const settingsImageUpload = () => {
    const logoDropzone = document.querySelector('#logo-dropzone');
    const faviconDropzone = document.querySelector('#favicon-dropzone');
    
    if (!logoDropzone && !faviconDropzone) {
        return;
    }

    const setupDropzone = (element, fieldName, hiddenInputId, maxSizeMB) => {
        if (!element) return;
        
        const progress = element.parentElement.querySelector('[data-upload-progress]');
        const bar = progress?.querySelector('[data-upload-bar]');
        const percentLabel = progress?.querySelector('[data-upload-percent]');
        const titleLabel = progress?.querySelector('[data-upload-label]');
        const timeLabel = progress?.querySelector('[data-upload-time]');
        const hiddenInput = document.getElementById(hiddenInputId);
        let startedAt = null;

        const setProgress = (file, percent) => {
            const safePercent = Math.max(0, Math.min(100, Number(percent) || 0));
            progress?.classList.remove('d-none');
            if (bar) {
                bar.style.width = `${safePercent}%`;
                bar.setAttribute('aria-valuenow', String(Math.round(safePercent)));
            }
            if (percentLabel) {
                percentLabel.textContent = `${Math.round(safePercent)}%`;
            }
            if (titleLabel) {
                titleLabel.textContent = file?.name ? `Enviando ${file.name}` : 'Enviando imagem';
            }
            if (timeLabel && startedAt && safePercent > 0) {
                const elapsed = (Date.now() - startedAt) / 1000;
                const remaining = Math.max(0, (elapsed / safePercent) * (100 - safePercent));
                timeLabel.textContent = safePercent >= 100 ? 'Processando imagem...' : `Tempo restante aproximado: ${Math.ceil(remaining)}s`;
            }
        };

        new window.Dropzone(element, {
            url: '/admin/configuracoes/upload-image',
            paramName: 'file',
            maxFilesize: maxSizeMB,
            maxFiles: 1,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            acceptedFiles: fieldName === 'favicon' ? '.ico,.png' : 'image/*',
            dictDefaultMessage: '',
            dictMaxFilesExceeded: 'Apenas uma imagem é permitida',
            dictFileTooBig: 'A imagem é muito grande.',
            autoProcessQueue: true,
            clickable: true,
            init() {
                this.on('addedfile', (file) => {
                    startedAt = Date.now();
                    setProgress(file, 0);
                    
                    if (this.files.length > 1) {
                        this.removeFile(this.files[0]);
                    }
                });
                this.on('uploadprogress', (file, percent) => setProgress(file, percent));
                this.on('success', (_file, response) => {
                    setProgress(_file, 100);
                    if (response.status === 'success' && response.data?.path) {
                        if (hiddenInput) {
                            hiddenInput.value = response.data.path;
                        }
                        
                        // Dropzone já mostra a imagem no espaço, não criar preview extra
                        notify(response);
                    } else {
                        notify({ status: 'error', message: 'Erro ao fazer upload da imagem.' });
                    }
                });
                this.on('error', (_file, response) => {
                    progress?.classList.add('d-none');
                    notify(typeof response === 'string' ? { status: 'error', message: response } : response);
                });
                this.on('removedfile', (file) => {
                    if (hiddenInput) hiddenInput.value = '';
                });
            },
        });
    };

    setupDropzone(logoDropzone, 'logo', 'logo', 2);
    setupDropzone(faviconDropzone, 'favicon', 'favicon', 0.5);
};

const calendarPage = () => {
    const element = document.querySelector('#calendar');
    if (!element) {
        return;
    }

    const calendar = new Calendar(element, {
        plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        editable: true,
        selectable: true,
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },
        events: element.dataset.events,
        dateClick: async (info) => {
            const html = document.querySelector('#calendar-event-template').innerHTML.replace('__DATE__', info.dateStr);
            const result = await Swal.fire({ title: 'Novo evento', html, showCancelButton: true, confirmButtonText: 'Salvar', cancelButtonText: 'Cancelar', focusConfirm: false, preConfirm: () => Object.fromEntries(new FormData(document.querySelector('#swal-event-form')).entries()) });
            if (result.isConfirmed) {
                await requestJson(element.dataset.store, { method: 'POST', body: JSON.stringify(result.value) });
                calendar.refetchEvents();
            }
        },
        eventDrop: async (info) => {
            await requestJson(`${element.dataset.updateBase}/${info.event.id}`, { method: 'PUT', body: JSON.stringify({ starts_at: info.event.startStr, ends_at: info.event.endStr }) });
        },
        eventResize: async (info) => {
            await requestJson(`${element.dataset.updateBase}/${info.event.id}`, { method: 'PUT', body: JSON.stringify({ starts_at: info.event.startStr, ends_at: info.event.endStr }) });
        },
    });

    calendar.render();
};

const chartNumber = new Intl.NumberFormat('pt-BR');
const chartMoney = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
const chartMoneyCompact = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 });
const chartCss = () => getComputedStyle(document.documentElement);
const chartTextColor = () => chartCss().getPropertyValue('--rc-muted').trim() || '#64748b';
const chartGridColor = () => chartCss().getPropertyValue('--rc-border').trim() || 'rgba(15, 23, 42, .10)';
const chartSurfaceColor = () => chartCss().getPropertyValue('--rc-surface').trim() || '#ffffff';
const chartPalette = () => {
    const css = chartCss();
    const colors = [1, 2, 3, 4, 5, 6]
        .map((index) => css.getPropertyValue(`--rc-chart-${index}`).trim())
        .filter(Boolean);

    return colors.length ? colors : ['#0f766e', '#2563eb', '#d4af37', '#dc2626', '#7c3aed', '#0e7490'];
};

const chartLabel = (label, fallback = 'Sem dados') => String(label || fallback)
    .replaceAll('_', ' ')
    .replace(/\s+/g, ' ')
    .trim();

const chartPayload = (canvas, options = {}) => {
    const emptyLabel = options.emptyLabel || 'Sem dados';
    const emptyValue = options.emptyValue ?? 0;
    let labels = [];
    let values = [];

    try {
        labels = JSON.parse(canvas.dataset.labels || '[]');
        values = JSON.parse(canvas.dataset.values || '[]');
    } catch (_error) {
        labels = [];
        values = [];
    }

    const normalizedLabels = Array.isArray(labels) ? labels.map((label) => chartLabel(label, emptyLabel)) : [];
    const normalizedValues = Array.isArray(values) ? values.map((value) => Number(value) || 0) : [];
    const empty = normalizedLabels.length === 0 || normalizedValues.every((value) => value === 0);

    return {
        labels: empty ? [emptyLabel] : normalizedLabels,
        values: empty ? [emptyValue] : normalizedValues,
        empty,
    };
};

const chartColors = (count, empty = false) => {
    if (empty) {
        return ['rgba(100, 116, 139, .28)'];
    }

    const palette = chartPalette();

    return Array.from({ length: Math.max(count, 1) }, (_item, index) => palette[index % palette.length]);
};

const chartTooltip = (currency = false) => ({
    callbacks: {
        label(context) {
            if (context.dataset.empty) {
                return 'Sem dados';
            }

            const label = context.label || context.dataset.label || '';
            const value = Number(context.raw) || 0;
            const formatted = currency ? chartMoney.format(value) : chartNumber.format(value);

            return label ? `${label}: ${formatted}` : formatted;
        },
    },
});

const legendOptions = (display = true) => ({
    display,
    position: 'bottom',
    align: 'center',
    labels: {
        boxHeight: 8,
        boxWidth: 8,
        color: chartTextColor(),
        font: { size: 11, weight: '600' },
        padding: 10,
        pointStyle: 'circle',
        usePointStyle: true,
    },
});

const circularDataset = (label, data) => ({
    label,
    data: data.values,
    backgroundColor: chartColors(data.values.length, data.empty),
    borderColor: chartSurfaceColor(),
    borderWidth: data.empty ? 0 : 2,
    empty: data.empty,
    hoverOffset: data.empty ? 0 : 4,
});

const barDataset = (label, data) => ({
    label,
    data: data.values,
    backgroundColor: chartColors(data.values.length, data.empty),
    borderRadius: 8,
    barPercentage: 0.72,
    categoryPercentage: 0.66,
    empty: data.empty,
    maxBarThickness: 44,
});

const doughnutOptions = (currency = false) => ({
    responsive: true,
    maintainAspectRatio: false,
    cutout: '68%',
    radius: '82%',
    layout: { padding: { top: 2, right: 4, bottom: 0, left: 4 } },
    plugins: {
        legend: legendOptions(true),
        tooltip: chartTooltip(currency),
    },
});

const barOptions = (currency = false) => ({
    responsive: true,
    maintainAspectRatio: false,
    layout: { padding: { top: 4, right: 8, bottom: 0, left: 0 } },
    plugins: {
        legend: legendOptions(false),
        tooltip: chartTooltip(currency),
    },
    scales: {
        x: {
            grid: { display: false },
            ticks: {
                autoSkip: true,
                color: chartTextColor(),
                font: { size: 10, weight: '600' },
                maxRotation: 0,
                minRotation: 0,
            },
        },
        y: {
            beginAtZero: true,
            border: { display: false },
            grid: { color: chartGridColor() },
            grace: '8%',
            ticks: {
                color: chartTextColor(),
                font: { size: 10 },
                maxTicksLimit: 5,
                callback(value) {
                    const numeric = Number(value) || 0;
                    return currency ? chartMoneyCompact.format(numeric) : chartNumber.format(numeric);
                },
            },
        },
    },
});

const polarOptions = () => ({
    responsive: true,
    maintainAspectRatio: false,
    radius: '74%',
    layout: { padding: { top: 2, right: 4, bottom: 0, left: 4 } },
    plugins: {
        legend: legendOptions(true),
        tooltip: chartTooltip(false),
    },
    scales: {
        r: {
            grid: { color: chartGridColor() },
            pointLabels: { color: chartTextColor(), font: { size: 10 } },
            ticks: { backdropColor: 'transparent', color: chartTextColor(), maxTicksLimit: 4 },
        },
    },
});

const activeCharts = [];

const refreshCharts = () => {
    activeCharts.forEach((entry) => {
        entry.instance?.destroy();
        entry.instance = new Chart(entry.canvas, entry.factory(entry.canvas));
    });
};

window.RoleCariocaRefreshCharts = refreshCharts;

const renderChart = (selector, factory) => {
    const canvas = document.querySelector(selector);
    if (!canvas) {
        return;
    }

    const instance = new Chart(canvas, factory(canvas));
    activeCharts.push({ canvas, factory, instance });
};

const dashboardCharts = () => {
    renderChart('#salesChart', (canvas) => {
        const data = chartPayload(canvas);

        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [barDataset('Receita', data)],
            },
            options: barOptions(true),
        };
    });

    renderChart('#dashboardFunnelChart', (canvas) => {
        const data = chartPayload(canvas, { emptyValue: 1 });

        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [circularDataset('Orcamentos', data)],
            },
            options: doughnutOptions(false),
        };
    });

    renderChart('#dashboardPaymentsChart', (canvas) => {
        const data = chartPayload(canvas);

        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [barDataset('Pagamentos', data)],
            },
            options: barOptions(true),
        };
    });

    renderChart('#dashboardTrafficChart', (canvas) => {
        const data = chartPayload(canvas, { emptyValue: 1 });

        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [circularDataset('Acessos', data)],
            },
            options: doughnutOptions(false),
        };
    });
};

const analyticsCharts = () => {
    renderChart('#analyticsRevenueChart', (canvas) => {
        const data = chartPayload(canvas, { emptyValue: 1 });

        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [circularDataset('Receita', data)],
            },
            options: doughnutOptions(true),
        };
    });

    renderChart('#analyticsFunnelChart', (canvas) => {
        const data = chartPayload(canvas);

        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [barDataset('Orcamentos', data)],
            },
            options: barOptions(false),
        };
    });

    renderChart('#analyticsSourceChart', (canvas) => {
        const data = chartPayload(canvas, { emptyValue: 1 });

        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [circularDataset('Origem', data)],
            },
            options: doughnutOptions(false),
        };
    });

    renderChart('#analyticsEventTypeChart', (canvas) => {
        const data = chartPayload(canvas, { emptyValue: 1 });

        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [circularDataset('Eventos', data)],
            },
            options: doughnutOptions(false),
        };
    });

    renderChart('#analyticsCampaignChart', (canvas) => {
        const data = chartPayload(canvas);

        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [barDataset('Campanhas', data)],
            },
            options: barOptions(false),
        };
    });
};

const clientNotifications = () => {
    const dropdown = document.querySelector('#client-notifications-dropdown');
    if (!dropdown) {
        return;
    }

    const badge = dropdown.querySelector('#notification-badge');
    const container = dropdown.querySelector('#notifications-list-container');
    const markAllBtn = dropdown.querySelector('#mark-all-read-btn');
    let lastUnreadCount = 0;
    let initialLoad = true;

    const playChime = () => {
        try {
            const context = new (window.AudioContext || window.webkitAudioContext)();
            
            // Nota 1
            const osc1 = context.createOscillator();
            const gain1 = context.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(880, context.currentTime); // A5
            gain1.gain.setValueAtTime(0.08, context.currentTime);
            gain1.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.35);
            osc1.connect(gain1);
            gain1.connect(context.destination);
            osc1.start();
            osc1.stop(context.currentTime + 0.35);

            // Nota 2 com pequeno delay
            setTimeout(() => {
                const osc2 = context.createOscillator();
                const gain2 = context.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1109.73, context.currentTime); // C#6
                gain2.gain.setValueAtTime(0.08, context.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.4);
                osc2.connect(gain2);
                gain2.connect(context.destination);
                osc2.start();
                osc2.stop(context.currentTime + 0.4);
            }, 110);
        } catch (e) {
            console.error("Audio error:", e);
        }
    };

    const fetchNotifications = async () => {
        try {
            const response = await fetch('/cliente/notificacoes', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) return;
            const data = await response.json();
            
            const unreadCount = data.unread_count || 0;
            const list = data.notifications || [];

            if (unreadCount > 0) {
                badge.textContent = unreadCount;
                badge.classList.remove('d-none');
                
                if (!initialLoad && unreadCount > lastUnreadCount) {
                    playChime();
                    const newItems = list.filter(n => !n.read_at).slice(0, unreadCount - lastUnreadCount);
                    newItems.forEach(item => {
                        if (window.Toastify) {
                            window.Toastify({
                                text: `🔔 Nova Notificação: ${item.title}`,
                                duration: 5000,
                                close: true,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "linear-gradient(to right, #0f766e, #0d9488)"
                                },
                                stopOnFocus: true
                            }).showToast();
                        }
                    });
                }
            } else {
                badge.classList.add('d-none');
            }

            lastUnreadCount = unreadCount;
            initialLoad = false;

            if (list.length === 0) {
                container.innerHTML = '<span class="dropdown-item text-muted text-center py-3">Nenhuma notificação.</span>';
            } else {
                container.innerHTML = list.map(item => {
                    const isRead = item.read_at !== null;
                    const readClass = isRead ? 'text-muted' : 'fw-bold';
                    const bgClass = isRead ? '' : 'bg-light';
                    return `
                        <a href="${item.url || '#'}" data-notification-id="${item.id}" class="dropdown-item d-flex align-items-start gap-2 py-2 ${bgClass} ${readClass}" style="white-space: normal;">
                            <i class="bi bi-bell-fill text-teal mt-1"></i>
                            <div class="w-100">
                                <div class="d-flex justify-content-between">
                                    <span class="text-truncate">${escapeHtml(item.title)}</span>
                                    <span class="text-muted small ms-2">${new Date(item.created_at).toLocaleDateString('pt-BR')}</span>
                                </div>
                                <div class="small text-muted text-wrap">${escapeHtml(item.message)}</div>
                            </div>
                        </a>
                    `;
                }).join('<div class="dropdown-divider"></div>');

                container.querySelectorAll('[data-notification-id]').forEach(link => {
                    link.addEventListener('click', async () => {
                        const id = link.dataset.notificationId;
                        try {
                            await fetch(`/cliente/notificacoes/${id}/lida`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrf,
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                        } catch (err) {
                            console.error(err);
                        }
                    });
                });
            }
        } catch (err) {
            console.error("Error fetching notifications", err);
        }
    };

    markAllBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            const response = await fetch('/cliente/notificacoes/lidas', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (response.ok) {
                fetchNotifications();
                if (window.toastr) {
                    window.toastr.success('Todas as notificações foram marcadas como lidas.');
                }
            }
        } catch (err) {
            console.error(err);
        }
    });

    fetchNotifications();
    setInterval(fetchNotifications, 15000);
};

document.addEventListener('DOMContentLoaded', () => {
    setupTheme();
    setupSidebarListener();
    clientNotifications();


    import('summernote/dist/summernote-lite.js').then(() => {
        $('.summernote').summernote({ height: 180, lang: 'pt-BR', toolbar: [['style', ['bold', 'italic', 'underline']], ['para', ['ul', 'ol', 'paragraph']], ['insert', ['link']], ['view', ['codeview']]] });
    });

    applyMasks();
    wireViaCep();
    ajaxForms();
    confirmDeletes();
    moduleCrud();
    uploadZone();
    moduleImageUpload();
    bannerImageUpload();
    settingsImageUpload();
    calendarPage();
    dashboardCharts();
    analyticsCharts();

    if ('serviceWorker' in navigator && window.location.protocol !== 'file:') {
        navigator.serviceWorker.register('/service-worker.js').catch(() => {});
    }
});
