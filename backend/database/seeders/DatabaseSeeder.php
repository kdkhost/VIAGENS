<?php

namespace Database\Seeders;

use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Models\ChangelogEntry;
use App\Models\Customer;
use App\Models\AnalyticsEvent;
use App\Models\ErpModule;
use App\Models\ErpRecord;
use App\Models\FinanceTransaction;
use App\Models\GatewayWebhookRule;
use App\Models\InternalCronTask;
use App\Models\MaintenanceAccessRule;
use App\Models\NotificationTemplate;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\QuoteRequest;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\WafRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->seedModules();
        $this->seedPermissions();
        $admin = $this->seedAdmin();
        $this->seedSettings();
        $this->seedGatewaysAndCrons();
        $this->seedCustomers();
        $this->seedOperationalRecords($admin->id);
        $this->seedOperationalWorkflows($admin);
        $this->seedAnalytics();
        $this->seedCalendars();
        $this->seedNotificationTemplates();
        $this->seedWafRules();
        $this->seedChangelog($admin->id);
        $this->call(CmsContentSeeder::class);
    }

    private function seedModules(): void
    {
        $order = 1;

        foreach (config('erp.modules') as $slug => $module) {
            ErpModule::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $module['name'],
                    'group' => $module['group'],
                    'icon' => $module['icon'],
                    'fields' => $module['fields'],
                    'is_active' => true,
                    'sort_order' => $order++,
                ],
            );
        }
    }

    private function seedPermissions(): void
    {
        $permissions = collect(config('erp.modules'))->keys()->flatMap(function (string $module) {
            return collect(config('erp.permissions'))->map(fn (string $action) => "{$module}.{$action}");
        });

        $permissions->push(
            'dashboard.visualizar',
            'calendario.gerenciar',
            'uploads.gerenciar',
            'configuracoes.gerenciar',
            'seguranca.gerenciar',
            'operacao.gerenciar',
            'notificacoes.gerenciar',
            'manutencao.gerenciar',
            'api.gerenciar',
            'gateways.gerenciar',
            'crons.gerenciar',
        );

        foreach ($permissions->unique() as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::query()->firstOrCreate(['name' => 'Super Administrador', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        $consultantPermissions = Permission::query()
            ->where('name', 'like', 'clientes.%')
            ->orWhere('name', 'like', 'leads.%')
            ->orWhere('name', 'like', 'crm.%')
            ->get();

        Role::query()->firstOrCreate(['name' => 'Consultor de Viagens', 'guard_name' => 'web'])
            ->syncPermissions($consultantPermissions);
    }

    private function seedAdmin(): User
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@rolecarioca.local'],
            [
                'name' => 'Administrador Role Carioca',
                'phone' => '+55 (21) 99999-0000',
                'document' => '00.000.000/0001-00',
                'password' => 'Admin@12345',
                'preferred_theme' => 'light',
                'email_verified_at' => now(),
            ],
        );

        $admin->assignRole('Super Administrador');

        return $admin;
    }

    private function seedSettings(): void
    {
        $settings = [
            ['brand', 'logo_text', 'Role Carioca Viagens', 'string', true],
            ['brand', 'primary_color', '#0f766e', 'color', true],
            ['brand', 'secondary_color', '#d4af37', 'color', true],
            ['pwa', 'name', 'Role Carioca Viagens ERP', 'string', true],
            ['pwa', 'theme_color', '#0f766e', 'color', true],
            ['pwa', 'display', 'standalone', 'string', true],
            ['pwa', 'background_color', '#0f172a', 'color', true],
            ['maintenance', 'enabled', false, 'boolean', false],
            ['maintenance', 'release_at', now()->addDays(7)->toDateTimeString(), 'datetime', false],
            ['maintenance', 'message', 'Estamos ajustando a operacao para atender voce melhor. O acesso sera liberado automaticamente.', 'string', false],
            ['integrations', 'whatsapp_provider', 'Evolution GO', 'string', false],
            ['integrations', 'maps_embed', 'Rio de Janeiro, RJ', 'string', true],
            ['integrations', 'mercadopago_mode', 'transparent_checkout', 'string', false],
            ['payments', 'default_gateway', 'mercadopago', 'string', false],
            ['cron', 'mode', 'internal-daemon-or-panel-minute-runner', 'string', false],
            ['smtp', 'from_name', 'Role Carioca Viagens', 'string', false],
        ];

        foreach ($settings as [$group, $key, $value, $type, $public]) {
            Setting::query()->updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => ['value' => $value], 'type' => $type, 'is_public' => $public],
            );
        }
    }

    private function seedGatewaysAndCrons(): void
    {
        $gatewayRows = [
            ['mercadopago', 'Mercado Pago Transparente', 'mercadopago', 'sandbox', ['pix', 'boleto', 'cartao'], true, true, 10, ['base_url' => env('MERCADOPAGO_BASE_URL', 'https://api.mercadopago.com'), 'notification_url' => url('/api/webhooks/mercadopago'), 'statement_descriptor' => 'ROLECARIOCA']],
            ['asaas', 'Asaas', 'asaas', 'sandbox', ['pix', 'boleto', 'cartao'], false, false, 20, ['base_url' => 'https://sandbox.asaas.com/api/v3', 'notification_url' => url('/api/webhooks/asaas'), 'due_days' => 3]],
            ['pagseguro', 'PagSeguro', 'pagseguro', 'sandbox', ['pix', 'boleto', 'cartao'], false, false, 30, ['notification_url' => url('/api/webhooks/pagseguro')]],
            ['pagarme', 'Pagar.me', 'pagarme', 'sandbox', ['pix', 'boleto', 'cartao'], false, false, 40, ['notification_url' => url('/api/webhooks/pagarme')]],
            ['stripe', 'Stripe', 'stripe', 'sandbox', ['cartao'], false, false, 50, ['notification_url' => url('/api/webhooks/stripe')]],
            ['paypal', 'PayPal', 'paypal', 'sandbox', ['cartao'], false, false, 60, ['notification_url' => url('/api/webhooks/paypal')]],
            ['pix-proprio', 'PIX proprio', 'pix_proprio', 'local', ['pix'], true, false, 70, ['instructions' => 'Confirme o comprovante no financeiro antes de liberar vouchers.']],
            ['boleto-proprio', 'Boleto proprio', 'boleto_proprio', 'local', ['boleto'], true, false, 80, ['instructions' => 'Emita o boleto pelo banco conveniado e informe a URL no retorno.']],
            ['cartao-manual', 'Cartao manual', 'cartao_manual', 'local', ['manual', 'cartao'], true, false, 90, ['instructions' => 'Registro manual para conciliacao externa.']],
        ];

        foreach ($gatewayRows as [$code, $name, $provider, $environment, $methods, $active, $default, $order, $settings]) {
            $gateway = PaymentGateway::query()->firstOrNew(['code' => $code]);
            $gateway->fill([
                'name' => $name,
                'provider' => $provider,
                'environment' => $gateway->exists ? $gateway->environment : $environment,
                'methods' => $gateway->exists && $gateway->methods ? $gateway->methods : $methods,
                'credentials' => $gateway->exists ? ($gateway->credentials ?: []) : [],
                'settings' => array_merge($settings, $gateway->exists ? ($gateway->settings ?: []) : []),
                'is_active' => $gateway->exists ? $gateway->is_active : $active,
                'is_default' => $gateway->exists ? $gateway->is_default : $default,
                'sort_order' => $gateway->exists ? $gateway->sort_order : $order,
            ]);
            $gateway->save();

            GatewayWebhookRule::query()->updateOrCreate(
                ['provider' => $provider, 'payment_gateway_id' => $gateway->id],
                [
                    'event_type' => null,
                    'reference_field' => in_array($provider, ['asaas'], true) ? 'payment.id' : 'data.id',
                    'status_field' => in_array($provider, ['asaas'], true) ? 'payment.status' : 'status',
                    'status_mapping' => [
                        'approved' => 'approved',
                        'paid' => 'paid',
                        'received' => 'approved',
                        'confirmed' => 'approved',
                        'pending' => 'pending',
                        'in_process' => 'in_process',
                        'rejected' => 'failed',
                        'cancelled' => 'canceled',
                        'canceled' => 'canceled',
                        'overdue' => 'overdue',
                    ],
                    'success_status' => 'approved',
                    'action' => 'update_payment_status',
                    'is_active' => true,
                ],
            );
        }

        if (! PaymentGateway::query()->where('is_default', true)->exists()) {
            PaymentGateway::query()->where('code', 'mercadopago')->update(['is_default' => true]);
        }

        $tasks = [
            ['payments-sync-pending', 'Sincronizar pagamentos pendentes', 'Consulta gateways configurados e atualiza baixas pendentes.', 'payments:sync-pending', 10, 180],
            ['webhooks-process-pending', 'Revisar webhooks pendentes', 'Normaliza logs recebidos que ainda nao foram revisados.', 'webhooks:process-pending', 5, 120],
            ['notifications-dispatch', 'Enviar notificacoes pendentes', 'Processa e-mails e WhatsApp cadastrados por templates.', 'notifications:dispatch-queue', 3, 180],
            ['calendar-reminders', 'Lembretes de calendario', 'Gera notificacoes para eventos proximos no FullCalendar.', 'calendar:send-reminders', 60, 120],
        ];

        foreach ($tasks as [$slug, $name, $description, $command, $frequency, $timeout]) {
            $task = InternalCronTask::query()->firstOrNew(['slug' => $slug]);
            $task->fill([
                'name' => $name,
                'description' => $description,
                'command' => $command,
                'parameters' => [],
                'frequency_minutes' => $frequency,
                'timeout_seconds' => $timeout,
                'without_overlap' => true,
                'is_active' => true,
            ]);

            if (! $task->exists) {
                $task->next_run_at = now();
            }

            $task->save();
        }
    }

    private function seedCustomers(): void
    {
        $customers = [
            ['name' => 'Mariana Souza', 'document' => '123.456.789-09', 'email' => 'mariana@example.com', 'phone' => '+55 (21) 98888-1111', 'whatsapp' => '+55 (21) 98888-1111', 'city' => 'Rio de Janeiro', 'state' => 'RJ'],
            ['name' => 'Carlos Eduardo Lima', 'document' => '987.654.321-00', 'email' => 'carlos@example.com', 'phone' => '+55 (21) 97777-2222', 'whatsapp' => '+55 (21) 97777-2222', 'city' => 'Niteroi', 'state' => 'RJ'],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(
                ['email' => $customer['email']],
                $customer + ['status' => 'ativo', 'password' => 'Cliente@12345'],
            );
        }
    }

    private function seedOperationalWorkflows(User $admin): void
    {
        $customer = Customer::query()->where('email', 'mariana@example.com')->first();
        $secondaryCustomer = Customer::query()->where('email', 'carlos@example.com')->first();
        $mercadoPagoGateway = PaymentGateway::query()->where('code', 'mercadopago')->first();

        if (! $customer) {
            return;
        }

        $quote = QuoteRequest::query()->updateOrCreate(
            ['protocol' => 'ORC-DEMO-001'],
            [
                'customer_id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'whatsapp' => $customer->whatsapp,
                'destination' => 'Rio de Janeiro',
                'start_date' => now()->addDays(20)->toDateString(),
                'end_date' => now()->addDays(24)->toDateString(),
                'travelers' => 2,
                'budget' => 9800,
                'source' => 'site',
                'status' => 'em_atendimento',
                'payload' => ['observacao' => 'Orcamento demo para validacao do fluxo comercial.'],
            ],
        );

        QuoteRequest::query()->updateOrCreate(
            ['protocol' => 'ORC-DEMO-002'],
            [
                'customer_id' => $secondaryCustomer?->id,
                'name' => $secondaryCustomer?->name ?? 'Cliente Instagram',
                'email' => $secondaryCustomer?->email ?? 'instagram@example.com',
                'whatsapp' => $secondaryCustomer?->whatsapp ?? '+55 (21) 96666-4444',
                'destination' => 'Buzios',
                'start_date' => now()->addDays(35)->toDateString(),
                'end_date' => now()->addDays(38)->toDateString(),
                'travelers' => 4,
                'budget' => 5200,
                'source' => 'instagram',
                'status' => 'novo',
                'payload' => ['observacao' => 'Lead social interessado em fim de semana premium.'],
            ],
        );

        QuoteRequest::query()->updateOrCreate(
            ['protocol' => 'ORC-DEMO-003'],
            [
                'customer_id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'whatsapp' => $customer->whatsapp,
                'destination' => 'Cruzeiro Rio e Ilhabela',
                'start_date' => now()->addMonths(2)->toDateString(),
                'end_date' => now()->addMonths(2)->addDays(5)->toDateString(),
                'travelers' => 2,
                'budget' => 12800,
                'source' => 'google',
                'status' => 'aprovado',
                'payload' => ['observacao' => 'Orcamento aprovado para composicao dos graficos executivos.'],
            ],
        );

        $reservation = Reservation::query()->updateOrCreate(
            ['code' => 'RSV-DEMO-001'],
            [
                'customer_id' => $customer->id,
                'title' => 'Rio Essencial Luxo',
                'starts_on' => now()->addDays(20)->toDateString(),
                'ends_on' => now()->addDays(24)->toDateString(),
                'travelers' => 2,
                'gross_amount' => 9800,
                'paid_amount' => 1500,
                'status' => 'confirmada',
                'metadata' => ['quote_request_id' => $quote->id],
            ],
        );

        $cruiseReservation = Reservation::query()->updateOrCreate(
            ['code' => 'RSV-DEMO-002'],
            [
                'customer_id' => $customer->id,
                'title' => 'Cruzeiro Rio e Ilhabela',
                'starts_on' => now()->addMonths(2)->toDateString(),
                'ends_on' => now()->addMonths(2)->addDays(5)->toDateString(),
                'travelers' => 2,
                'gross_amount' => 12800,
                'paid_amount' => 3200,
                'status' => 'confirmada',
                'metadata' => ['quote_protocol' => 'ORC-DEMO-003'],
            ],
        );

        PaymentTransaction::query()->updateOrCreate(
            ['external_reference' => 'PAY-DEMO-001'],
            [
                'reservation_id' => $reservation->id,
                'customer_id' => $customer->id,
                'payment_gateway_id' => $mercadoPagoGateway?->id,
                'gateway' => 'mercadopago',
                'method' => 'pix',
                'status' => 'configuration_required',
                'amount' => 1500,
                'installments' => 1,
                'payer_email' => $customer->email,
                'payer_document' => $customer->document,
                'request_payload' => ['description' => 'Entrada pacote Rio Essencial Luxo'],
                'response_payload' => ['message' => 'Configure MERCADOPAGO_ACCESS_TOKEN para emissao real.'],
            ],
        );

        PaymentTransaction::query()->updateOrCreate(
            ['external_reference' => 'PAY-DEMO-002'],
            [
                'reservation_id' => $cruiseReservation->id,
                'customer_id' => $customer->id,
                'payment_gateway_id' => $mercadoPagoGateway?->id,
                'gateway' => 'mercadopago',
                'method' => 'cartao',
                'status' => 'approved',
                'amount' => 3200,
                'installments' => 6,
                'payer_email' => $customer->email,
                'payer_document' => $customer->document,
                'request_payload' => ['description' => 'Entrada cruzeiro Rio e Ilhabela'],
                'response_payload' => ['message' => 'Pagamento demonstrativo aprovado.'],
            ],
        );

        PaymentTransaction::query()->updateOrCreate(
            ['external_reference' => 'PAY-DEMO-003'],
            [
                'reservation_id' => $reservation->id,
                'customer_id' => $customer->id,
                'payment_gateway_id' => $mercadoPagoGateway?->id,
                'gateway' => 'mercadopago',
                'method' => 'boleto',
                'status' => 'pending',
                'amount' => 890,
                'installments' => 1,
                'payer_email' => $customer->email,
                'payer_document' => $customer->document,
                'ticket_url' => 'https://example.com/boleto-demo',
                'request_payload' => ['description' => 'Parcela demonstrativa boleto'],
                'response_payload' => ['message' => 'Boleto demonstrativo gerado.'],
            ],
        );

        SystemNotification::query()->updateOrCreate(
            [
                'notifiable_type' => User::class,
                'notifiable_id' => $admin->id,
                'title' => 'Fluxo comercial demo pronto',
            ],
            [
                'category' => 'operacao',
                'message' => 'Orcamento, reserva e pagamento demonstrativo foram cadastrados.',
                'url' => route('admin.operations.index', [], false),
                'metadata' => ['reservation_id' => $reservation->id],
            ],
        );

        SystemNotification::query()->updateOrCreate(
            [
                'notifiable_type' => Customer::class,
                'notifiable_id' => $customer->id,
                'title' => 'Pacote Confirmado',
            ],
            [
                'category' => 'viagem',
                'message' => 'Sua viagem Rio Essencial Luxo está confirmada!',
                'url' => '#',
                'metadata' => ['reservation_id' => $reservation->id],
            ],
        );

        SystemNotification::query()->updateOrCreate(
            [
                'notifiable_type' => Customer::class,
                'notifiable_id' => $customer->id,
                'title' => 'Pagamento Recebido',
            ],
            [
                'category' => 'financeiro',
                'message' => 'Recebemos o pagamento de R$ 1.500,00 referente à sua reserva.',
                'url' => '#',
                'metadata' => ['reservation_id' => $reservation->id],
            ],
        );

        MaintenanceAccessRule::query()->updateOrCreate(
            ['type' => 'ip', 'value' => '127.0.0.1'],
            ['label' => 'Ambiente local', 'expires_at' => now()->addYears(2), 'is_active' => true],
        );
    }

    private function seedOperationalRecords(int $userId): void
    {
        $examples = [
            'leads' => ['nome' => 'Familia Andrade', 'contato' => '+55 (21) 96666-3333', 'interesse' => 'Pacote Buzios premium', 'etapa' => 'Proposta', 'valor_estimado' => 'R$ 8.500,00'],
            'pacotes' => ['titulo' => 'Rio Essencial Luxo', 'destino' => 'Rio de Janeiro', 'data_saida' => now()->addDays(20)->toDateString(), 'data_retorno' => now()->addDays(24)->toDateString(), 'preco' => 'R$ 4.900,00', 'descricao' => '<p>Hospedagem, city tour, transfer e experiencia gastronomica.</p>'],
            'excursoes' => ['titulo' => 'Arraial do Cabo Premium', 'roteiro' => 'Praias, passeio de barco e almoco', 'embarque' => now()->addDays(15)->format('Y-m-d H:i'), 'vagas' => '42', 'valor' => 'R$ 349,90'],
            'cruzeiros' => ['navio' => 'Costa Serena', 'companhia' => 'Costa Cruzeiros', 'rota' => 'Rio, Santos, Ilhabela', 'data_saida' => now()->addMonths(2)->toDateString(), 'preco' => 'R$ 3.200,00'],
            'financeiro' => ['descricao' => 'Entrada pacote Rio Essencial Luxo', 'tipo' => 'Receita', 'forma' => 'PIX', 'vencimento' => now()->addDays(3)->toDateString(), 'valor' => 'R$ 1.500,00'],
            'blog' => ['titulo' => 'Quando visitar o Rio de Janeiro', 'slug' => 'quando-visitar-o-rio-de-janeiro', 'resumo' => 'Guia sazonal para planejar uma viagem completa.', 'conteudo' => '<p>Veja clima, eventos e melhores epocas.</p>', 'publicado_em' => now()->toDateTimeString()],
        ];

        foreach ($examples as $slug => $payload) {
            $module = ErpModule::query()->where('slug', $slug)->first();
            if (! $module) {
                continue;
            }

            $title = $payload['titulo']
                ?? $payload['nome']
                ?? $payload['descricao']
                ?? $payload['navio']
                ?? $payload['cliente']
                ?? ucfirst($slug);

            ErpRecord::query()->updateOrCreate(
                ['module_slug' => $slug, 'title' => $title],
                [
                    'erp_module_id' => $module->id,
                    'code' => strtoupper(substr($slug, 0, 3)).'-SEED',
                    'status' => 'ativo',
                    'amount' => $this->money($payload['valor'] ?? $payload['preco'] ?? $payload['valor_estimado'] ?? null),
                    'starts_on' => $payload['data_saida'] ?? $payload['embarque'] ?? $payload['vencimento'] ?? null,
                    'ends_on' => $payload['data_retorno'] ?? null,
                    'data' => $payload,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ],
            );
        }

        FinanceTransaction::query()->updateOrCreate(
            ['description' => 'Entrada pacote Rio Essencial Luxo'],
            ['type' => 'receita', 'amount' => 1500, 'due_date' => now()->addDays(3), 'payment_method' => 'PIX', 'status' => 'recebido', 'paid_at' => now()]
        );
    }

    private function seedCalendars(): void
    {
        $sources = [
            ['slug' => 'eventos', 'name' => 'Eventos', 'color' => '#0d6efd'],
            ['slug' => 'viagens', 'name' => 'Viagens', 'color' => '#198754'],
            ['slug' => 'excursoes', 'name' => 'Excursoes', 'color' => '#dc3545'],
            ['slug' => 'financeiro', 'name' => 'Financeiro', 'color' => '#d4af37'],
            ['slug' => 'equipe', 'name' => 'Equipe', 'color' => '#6f42c1'],
            ['slug' => 'feriados', 'name' => 'Feriados nacionais', 'color' => '#6c757d'],
        ];

        foreach ($sources as $source) {
            CalendarSource::query()->updateOrCreate(['slug' => $source['slug']], $source + ['is_active' => true]);
        }

        $travel = CalendarSource::query()->where('slug', 'viagens')->first();
        CalendarEvent::query()->updateOrCreate(
            ['title' => 'Saida Rio Essencial Luxo'],
            ['calendar_source_id' => $travel->id, 'starts_at' => now()->addDays(20)->setTime(8, 0), 'ends_at' => now()->addDays(24)->setTime(18, 0), 'all_day' => false, 'location' => 'Rio de Janeiro, RJ']
        );

        $holidaySource = CalendarSource::query()->where('slug', 'feriados')->first();
        foreach ([now()->year, now()->addYear()->year] as $year) {
            foreach ($this->brazilianHolidays($year) as $holiday) {
                CalendarEvent::query()->updateOrCreate(
                    ['title' => $holiday['title'], 'starts_at' => $holiday['date'].' 00:00:00'],
                    ['calendar_source_id' => $holidaySource->id, 'ends_at' => $holiday['date'].' 23:59:59', 'all_day' => true, 'location' => 'Brasil']
                );
            }
        }
    }

    private function seedAnalytics(): void
    {
        $events = [
            ['visita', 'google', 'rio-premium', null, ['page' => '/']],
            ['visita', 'instagram', 'arraial-premium', null, ['page' => '/excursoes']],
            ['visita', 'direto', 'sem-campanha', null, ['page' => '/pacotes']],
            ['visita', 'whatsapp', 'atendimento', null, ['page' => '/contato']],
            ['lead', 'site', 'orcamento', 9800, ['destination' => 'Rio de Janeiro']],
            ['lead', 'instagram', 'buzios-premium', 5200, ['destination' => 'Buzios']],
            ['conversao', 'site', 'rio-premium', 1500, ['method' => 'pix']],
            ['conversao', 'google', 'cruzeiro-premium', 3200, ['method' => 'cartao']],
        ];

        foreach ($events as [$event, $source, $campaign, $value, $metadata]) {
            AnalyticsEvent::query()->updateOrCreate(
                ['event' => $event, 'source' => $source, 'campaign' => $campaign],
                [
                    'value' => $value,
                    'session_id' => 'seed-'.md5($event.$source.$campaign),
                    'ip_address' => '127.0.0.1',
                    'metadata' => $metadata,
                ],
            );
        }
    }

    private function seedNotificationTemplates(): void
    {
        $templates = [
            ['email', 'recuperacao-senha', 'Recuperacao de senha', 'Recuperacao de senha', '<p>Ola {{nome}}, use o link {{link}} para redefinir sua senha.</p>', ['nome', 'link']],
            ['email', 'boas-vindas', 'Boas-vindas', 'Bem-vindo a Role Carioca Viagens', '<p>Ola {{nome}}, sua conta foi criada com sucesso.</p>', ['nome']],
            ['email', 'novo-orcamento', 'Novo orcamento', 'Recebemos seu pedido', '<p>Ola {{nome}}, recebemos seu orcamento para {{destino}}.</p>', ['nome', 'destino']],
            ['email', 'novo-cliente', 'Novo cliente', 'Novo cliente cadastrado', '<p>Cliente {{nome}} entrou no CRM pela origem {{origem}}.</p>', ['nome', 'origem']],
            ['whatsapp', 'pagamento-recebido', 'Pagamento recebido', null, 'Ola {{nome}}, confirmamos o pagamento de {{valor}}. Obrigado por viajar com a Role Carioca Viagens.', ['nome', 'valor']],
            ['whatsapp', 'cancelamento', 'Cancelamento', null, 'Ola {{nome}}, sua solicitacao {{protocolo}} foi cancelada conforme solicitado.', ['nome', 'protocolo']],
            ['whatsapp', 'aprovacao', 'Aprovacao', null, 'Ola {{nome}}, sua reserva {{codigo}} foi aprovada. Boa viagem!', ['nome', 'codigo']],
            ['push', 'lembrete-viagem', 'Lembrete de viagem', null, 'Sua viagem {{codigo}} esta chegando. Confira documentos e vouchers.', ['codigo']],
        ];

        foreach ($templates as [$channel, $slug, $name, $subject, $body, $variables]) {
            NotificationTemplate::query()->updateOrCreate(
                ['slug' => $slug],
                compact('channel', 'name', 'subject', 'body', 'variables') + ['is_active' => true],
            );
        }
    }

    private function seedWafRules(): void
    {
        $rules = [
            ['Bloqueio SQLi basico', 'sql_injection', '(union.+select|or\\s+1\\s*=\\s*1|information_schema)', 'block', 90],
            ['Bloqueio XSS basico', 'xss', '(<script|javascript:|onerror\\s*=)', 'block', 90],
            ['Bloqueio traversal', 'directory_traversal', '(\\.\\.\\/|\\.\\.\\\\)', 'block', 80],
            ['Bloqueio upload php', 'upload_malicioso', '\\.(php|phtml|phar)$', 'block', 85],
        ];

        foreach ($rules as [$name, $type, $pattern, $action, $score]) {
            WafRule::query()->updateOrCreate(['name' => $name], compact('type', 'pattern', 'action', 'score') + ['is_active' => true]);
        }
    }

    private function seedChangelog(int $userId): void
    {
        ChangelogEntry::query()->updateOrCreate(
            ['version' => '0.1.0', 'category' => 'Added', 'title' => 'Base ERP SaaS Turismo Premium'],
            ['description' => 'Scaffold Laravel 13, AdminLTE 4, modulos AJAX, API v1, WAF, calendario, uploads, templates e documentacao inicial.', 'created_by' => $userId],
        );
    }

    private function money(?string $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/[^0-9,\.-]/', '', $value);
        $normalized = str_replace('.', '', (string) $normalized);
        $normalized = str_replace(',', '.', $normalized);

        return (float) $normalized;
    }

    /** @return array<int, array{title: string, date: string}> */
    private function brazilianHolidays(int $year): array
    {
        $easter = Carbon::createFromTimestamp(easter_date($year))->startOfDay();

        return [
            ['title' => 'Confraternizacao Universal', 'date' => "{$year}-01-01"],
            ['title' => 'Carnaval', 'date' => $easter->copy()->subDays(47)->toDateString()],
            ['title' => 'Sexta-feira Santa', 'date' => $easter->copy()->subDays(2)->toDateString()],
            ['title' => 'Tiradentes', 'date' => "{$year}-04-21"],
            ['title' => 'Dia do Trabalho', 'date' => "{$year}-05-01"],
            ['title' => 'Corpus Christi', 'date' => $easter->copy()->addDays(60)->toDateString()],
            ['title' => 'Independencia do Brasil', 'date' => "{$year}-09-07"],
            ['title' => 'Nossa Senhora Aparecida', 'date' => "{$year}-10-12"],
            ['title' => 'Finados', 'date' => "{$year}-11-02"],
            ['title' => 'Proclamacao da Republica', 'date' => "{$year}-11-15"],
            ['title' => 'Dia da Consciencia Negra', 'date' => "{$year}-11-20"],
            ['title' => 'Natal', 'date' => "{$year}-12-25"],
        ];
    }
}
