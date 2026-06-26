# Sistema de Viagens

ERP SaaS premium para agência de viagens e operadora de turismo, com backend Laravel 13/PHP 8.4+, frontend público Next.js/Tailwind CSS v4, painel AdminLTE 4, API REST v1, RBAC, WAF, auditoria, uploads, FullCalendar 6, PWA e instalador automático.

## Recursos

- Frontend público em Next.js: home, destinos, pacotes, excursões, cruzeiros, hospedagens, parceiros, promoções, blog, sobre, contato, orçamento e área do cliente.
- Backend Laravel 13 com AdminLTE 4 original, dark/light, dashboard executivo, menu dinâmico e CRUD AJAX.
- Módulos: clientes, leads, CRM, pacotes, excursões, roteiros, hospedagens, passagens, cruzeiros, fornecedores, operadoras, comissões, contratos, documentos, financeiro, relatórios, blog, CMS, marketing, cupons, afiliados e atendimento.
- Segurança: RBAC Spatie, WAF, rate limit, CSRF, logs de acesso, auditoria, respostas JSON padronizadas e JWT para API.
- Operação: portal do cliente com recuperação de senha, solicitação pública de orçamento, reservas, pagamentos Mercado Pago transparente, webhooks, analytics, logs/auditoria, FullCalendar 6, feriados nacionais brasileiros, uploads com preview/barra global/metadados/conversão WebP quando GD estiver ativo, PHPMailer, templates de e-mail/WhatsApp Evolution GO e PWA.

## Tecnologias

- PHP 8.4+, Laravel 13, Composer, MariaDB 11+.
- Next.js 16, React 19, Tailwind CSS v4.
- AdminLTE 4, Bootstrap 5, SweetAlert2, Toastr, Toastify, Summernote, Chart.js, Dropzone, FullCalendar 6, Inputmask, PHPMailer.

## Estrutura

- `backend`: Laravel 13, AdminLTE, API, migrations, seeders e comandos Artisan.
- `frontend`: Next.js/Tailwind para o site público.
- `docs`: DER, dicionário de dados, OpenAPI, segurança e deploy.
- `scripts`: instalação, build, backup, restauração, auditoria e ZIP.
- `uploads`, `logs`, `cache`, `storage`: pastas auxiliares para hospedagem compartilhada.

## Instalação Windows 11

1. Instale PHP 8.4+, Composer, Node.js 24+ e MariaDB 11+.
2. Crie o banco `role_carioca_viagens` em MariaDB.
3. Ajuste `backend/.env` com usuário, senha e host do MariaDB.
4. Execute:

```powershell
.\scripts\install-windows.ps1
```

URLs locais padrão:

- Frontend público: `http://127.0.0.1:3013/`
- Painel administrativo: `http://127.0.0.1:8013/admin/`
- Login administrativo: `http://127.0.0.1:8013/login`
- API v1: `http://127.0.0.1:8013/api/v1`

Credencial inicial:

- E-mail: `admin@rolecarioca.local`
- Senha: `Admin@12345`

## Instalação Linux/cPanel

1. Aponte o domínio para a raiz do projeto ou para `backend/public`.
2. Garanta PHP 8.4+, extensões `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`.
3. Crie banco MariaDB e usuário no cPanel.
4. Ajuste `backend/.env`.
5. Execute SSH:

```bash
bash scripts/install-linux.sh
```

O `.htaccess` da raiz redireciona para `backend/public`, ocultando `public` na URL.

## Banco de Dados

As migrations criam tabelas para usuários, permissões, módulos ERP, registros, clientes, orçamentos, reservas, pagamentos, webhooks, financeiro, templates, fila de e-mail, calendário, uploads, auditoria, WAF, analytics, tickets, manutenção e changelog. Consulte:

- `docs/DER.md`
- `docs/DICIONARIO_DADOS.md`
- `backend/database/sql/mysql_artifacts.sql` para views, procedure e trigger MariaDB opcionais.

### Política de preservação de dados

Atualizações do projeto nunca devem apagar o banco real. Use somente migrations incrementais:

```powershell
php artisan migrate --force
php artisan db:seed --force
```

Não use `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, remoção de `database.sqlite` ou comandos `DROP TABLE` no SQLite/MariaDB/MySQL real. Auditorias e testes que precisam recriar schema devem usar banco temporário isolado ou SQLite em memória.

## SMTP

Configure `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` e `MAIL_FROM_NAME` em `backend/.env`. Os envios usam PHPMailer via templates cadastrados.

## Integrações

- Mercado Pago transparente: configure `MERCADOPAGO_ACCESS_TOKEN`, `MERCADOPAGO_PUBLIC_KEY` e, em produção, `MERCADOPAGO_NOTIFICATION_URL`.
- Evolution GO: configure `EVOLUTION_API_URL`, `EVOLUTION_API_TOKEN` e `EVOLUTION_INSTANCE`.
- Frontend Next.js: copie `frontend/.env.example` para `frontend/.env.local` e ajuste `NEXT_PUBLIC_API_URL`.
- Webhooks: `POST /api/webhooks/mercadopago` e `POST /api/webhooks/evolution`.

## API

API versionada em `/api/v1`, com JWT:

- `POST /api/v1/auth/login`
- `POST /api/v1/public/orcamentos`
- `GET /api/v1/modules`
- `GET|POST|PUT|DELETE /api/v1/{module}`

Rotas administrativas adicionais:

- `GET /admin/analytics`
- `GET /admin/integracoes`
- `GET /admin/logs-auditoria`
- `GET|POST /cliente/recuperar-senha`

Contrato completo: `docs/openapi.yaml`.

## Build

```powershell
.\scripts\build-all.ps1
```

## Backup e Restauração

```powershell
.\scripts\backup-database.ps1
.\scripts\restore-database.ps1 -Arquivo .\storage\backups\backup.sql
```

## Auditoria

```powershell
.\scripts\audit.ps1
```

## ZIP

```powershell
.\scripts\make-zip.ps1
```

O ZIP final fica em `dist/role-carioca-viagens-erp.zip`.

## Licença

Projeto comercial privado para Role Carioca Viagens. Ajuste a licença jurídica antes de distribuir para terceiros.

## Changelog

Segue Keep a Changelog em `CHANGELOG.md`. Para registrar alterações:

```powershell
cd backend
php artisan system:changelog "Descricao curta" --category=Added --description="Detalhe operacional"
```
