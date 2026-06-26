<?php

namespace Tests\Feature;

use App\Models\ErpRecord;
use App\Models\PaymentTransaction;
use App\Models\QuoteRequest;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk()->assertSee('Role Carioca Viagens');
    }

    public function test_api_login_and_module_list_follow_standard_json(): void
    {
        $this->seed();

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@rolecarioca.local',
            'password' => 'Admin@12345',
        ]);

        $login->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['access_token']]);

        $token = $login->json('data.access_token');

        $this->withToken($token)
            ->getJson('/api/v1/modules')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['modules']]);
    }

    public function test_admin_web_login_redirects_when_not_ajax(): void
    {
        $this->seed();

        $response = $this
            ->withSession(['captcha_answer' => 7])
            ->post('/login', [
                'email' => 'admin@rolecarioca.local',
                'password' => 'Admin@12345',
                'captcha' => '7',
            ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Dashboard Executivo');
    }

    public function test_authenticated_module_crud_uses_ajax_json(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        $response = $this->actingAs($user)->postJson('/admin/modulos/pacotes', [
            'status' => 'ativo',
            'titulo' => 'Teste pacote automatizado',
            'destino' => 'Rio de Janeiro',
            'data_saida' => now()->addDays(10)->toDateString(),
            'data_retorno' => now()->addDays(14)->toDateString(),
            'preco' => 'R$ 2.500,00',
            'descricao' => 'Pacote criado por teste automatizado.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.record.title', 'Teste pacote automatizado')
            ->assertJsonPath('data.redirect', route('admin.modules.index', 'pacotes', false));
        $this->assertStringNotContainsString('http://', $response->json('data.redirect'));
        $this->assertStringNotContainsString('https://', $response->json('data.redirect'));

        $this->assertDatabaseHas('erp_records', [
            'module_slug' => 'pacotes',
            'title' => 'Teste pacote automatizado',
        ]);

        $record = ErpRecord::query()->where('title', 'Teste pacote automatizado')->firstOrFail();

        $this->actingAs($user)
            ->deleteJson("/admin/modulos/pacotes/{$record->id}")
            ->assertOk()
            ->assertJsonPath('status', 'success');
    }

    public function test_public_quote_request_creates_protocol(): void
    {
        $this->seed();

        $response = $this->postJson('/api/v1/public/orcamentos', [
            'name' => 'Cliente Teste',
            'email' => 'cliente.teste@example.com',
            'whatsapp' => '+55 (21) 98888-7777',
            'destination' => 'Arraial do Cabo',
            'travelers' => 2,
            'budget' => 'R$ 3.500,00',
            'message' => 'Viagem em familia.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['protocol']]);

        $this->assertDatabaseHas('quote_requests', [
            'email' => 'cliente.teste@example.com',
            'destination' => 'Arraial do Cabo',
        ]);
    }

    public function test_customer_can_login_and_view_portal(): void
    {
        $this->seed();

        $login = $this->postJson('/cliente/login', [
            'email' => 'mariana@example.com',
            'password' => 'Cliente@12345',
        ]);

        $login->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.redirect', route('client.dashboard', [], false));
        $this->assertStringNotContainsString('http://', $login->json('data.redirect'));
        $this->assertStringNotContainsString('https://', $login->json('data.redirect'));

        $this->get('/cliente')
            ->assertOk()
            ->assertSee('Minhas reservas');
    }

    public function test_admin_can_register_mercadopago_payment_without_credentials(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();
        $quote = QuoteRequest::query()->firstOrFail();

        $response = $this->actingAs($user)->postJson('/admin/operacao/pagamentos', [
            'customer_id' => $quote->customer_id,
            'method' => 'pix',
            'amount' => 'R$ 450,00',
            'description' => 'Sinal de reserva automatizado',
            'payer_email' => $quote->email,
            'payer_document' => '123.456.789-09',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.payment.status', 'configuration_required');

        $this->assertDatabaseHas('payment_transactions', [
            'payer_email' => $quote->email,
            'method' => 'pix',
            'status' => 'configuration_required',
        ]);

        $this->assertGreaterThan(0, PaymentTransaction::query()->count());
    }

    public function test_admin_system_pages_are_available(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        foreach (['/admin/analytics', '/admin/integracoes', '/admin/logs-auditoria'] as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk();
        }
    }

    public function test_admin_analytics_charts_use_standardized_layout(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin/analytics')
            ->assertOk()
            ->assertSee('premium-card chart-card', false)
            ->assertSee('chart-card-header', false)
            ->assertSee('chart-shell chart-shell-sm', false)
            ->assertSee('chart-shell chart-shell-md', false)
            ->assertSee('id="analyticsRevenueChart"', false)
            ->assertSee('id="analyticsSourceChart"', false)
            ->assertSee('id="analyticsCampaignChart"', false);
    }

    public function test_admin_pages_use_adminlte_card_layout(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        foreach ([
            '/admin',
            '/admin/analytics',
            '/admin/operacao',
            '/admin/notificacoes',
            '/admin/integracoes',
            '/admin/logs-auditoria',
            '/admin/manutencao',
            '/admin/seguranca',
            '/admin/configuracoes',
            '/admin/uploads',
            '/admin/calendario',
            '/admin/modulos/pacotes',
        ] as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertSee('card admin-card premium-card', false)
                ->assertSee('card-header chart-card-header', false)
                ->assertSee('card-body', false);
        }
    }

    public function test_admin_module_crud_pages_are_separated(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();
        $record = ErpRecord::query()->where('module_slug', 'pacotes')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin/modulos/pacotes')
            ->assertOk()
            ->assertSee('Registros')
            ->assertSee(route('admin.modules.create', 'pacotes', false), false)
            ->assertDontSee('id="record-form"', false)
            ->assertDontSee('Cadastrar registro');

        $this->actingAs($user)
            ->get('/admin/modulos/pacotes/cadastrar')
            ->assertOk()
            ->assertSee('Cadastrar registro')
            ->assertSee('class="js-ajax-form"', false)
            ->assertDontSee('id="records-table"', false);

        $this->actingAs($user)
            ->get("/admin/modulos/pacotes/{$record->id}/editar")
            ->assertOk()
            ->assertSee('Editar registro')
            ->assertSee('class="js-ajax-form"', false)
            ->assertDontSee('id="records-table"', false);

        $this->actingAs($user)
            ->get("/admin/modulos/pacotes/{$record->id}")
            ->assertOk()
            ->assertSee('Dados do registro')
            ->assertSee('Acoes')
            ->assertDontSee('class="js-ajax-form"', false);
    }

    public function test_admin_operational_forms_have_dedicated_pages(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();
        $quote = QuoteRequest::query()->firstOrFail();

        foreach ([
            '/admin/operacao/reservas/cadastrar',
            '/admin/operacao/pagamentos/cadastrar',
            "/admin/operacao/orcamentos/{$quote->id}/editar",
            '/admin/notificacoes/templates/cadastrar',
            '/admin/notificacoes/whatsapp-teste',
            '/admin/manutencao/editar',
            '/admin/manutencao/liberacoes/cadastrar',
            '/admin/seguranca/waf/cadastrar',
            '/admin/configuracoes/cadastrar',
            '/admin/uploads/enviar',
        ] as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertSee('card admin-card premium-card', false);
        }

        foreach ([
            '/admin/operacao' => 'action="'.route('admin.operations.reservations.store', [], false).'"',
            '/admin/notificacoes' => 'action="'.route('admin.notifications.templates.store', [], false).'"',
            '/admin/manutencao' => 'action="'.route('admin.maintenance.update', [], false).'"',
            '/admin/seguranca' => 'action="'.route('admin.security.waf.store', [], false).'"',
            '/admin/configuracoes' => 'action="'.route('admin.settings.store', [], false).'"',
            '/admin/uploads' => 'id="upload-dropzone"',
        ] as $uri => $forbiddenMarkup) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertDontSee($forbiddenMarkup, false);
        }
    }

    public function test_admin_notifications_page_and_read_all_action_are_functional(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();
        $notification = SystemNotification::query()->create([
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'category' => 'teste',
            'title' => 'Notificacao automatizada',
            'message' => 'Validacao da central administrativa.',
            'url' => 'http://127.0.0.1:8000/admin/operacao',
        ]);

        $response = $this->actingAs($user)->get('/admin/notificacoes');

        $response->assertOk()
            ->assertSee('Templates cadastrados')
            ->assertSee(route('admin.notifications.templates.create', [], false), false)
            ->assertSee('href="/admin/operacao"', false)
            ->assertDontSee('127.0.0.1:8000', false)
            ->assertDontSee('localhost:8000', false)
            ->assertSee('Marcar todas')
            ->assertSee('nav-treeview', false)
            ->assertSee('/admin/notificacoes" class="nav-link active"', false);

        $readAll = $this->actingAs($user)
            ->postJson('/admin/notificacoes/lidas')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertGreaterThanOrEqual(1, $readAll->json('data.updated'));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_admin_module_sidebar_keeps_current_group_open(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        $response = $this->actingAs($user)->get('/admin/modulos/pacotes');

        $response->assertOk()
            ->assertSee('Produtos')
            ->assertSee('Pacotes Turisticos')
            ->assertSee('<li class="nav-item menu-open">', false)
            ->assertSee('href="'.route('admin.modules.index', 'pacotes').'" class="nav-link active"', false);
    }

    public function test_admin_theme_toggle_persists_user_preference(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@rolecarioca.local')->firstOrFail();

        $this->actingAs($user)
            ->postJson('/admin/tema', ['theme' => 'dark'])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.theme', 'dark');

        $this->assertDatabaseHas('users', [
            'email' => 'admin@rolecarioca.local',
            'preferred_theme' => 'dark',
        ]);

        $this->actingAs($user->fresh())
            ->get('/admin')
            ->assertOk()
            ->assertSee('<html lang="pt-BR" data-bs-theme="dark">', false)
            ->assertSee('data-theme-url="'.route('admin.theme.update').'"', false)
            ->assertSee('aria-pressed="true"', false);
    }

    public function test_admin_theme_styles_use_consistent_design_tokens(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        $infoBox = file_get_contents(resource_path('views/components/admin/info-box.blade.php'));
        $card = file_get_contents(resource_path('views/components/admin/card.blade.php'));

        $this->assertStringContainsString('[data-bs-theme="dark"]', $css);
        $this->assertStringContainsString('--rc-page:', $css);
        $this->assertStringContainsString('--rc-surface:', $css);
        $this->assertStringContainsString('--rc-badge-bg:', $css);
        $this->assertStringContainsString('--rc-chart-1:', $css);
        $this->assertStringContainsString('.badge.text-bg-light', $css);
        $this->assertStringContainsString('.admin-info-box-primary', $css);
        $this->assertStringContainsString('.btn-outline-primary', $css);
        $this->assertStringContainsString('position: sticky !important;', $css);
        $this->assertStringContainsString('--rc-admin-header-height:', $css);
        $this->assertStringContainsString('admin-info-box admin-info-box-', $infoBox);
        $this->assertStringContainsString('admin-tone-{{ $variant }}', $card);
        $this->assertStringNotContainsString('text-bg-{{ $variant }}', $infoBox);
    }

    public function test_customer_password_recovery_flow_is_functional(): void
    {
        $this->seed();

        $response = $this->postJson('/cliente/recuperar-senha', [
            'email' => 'mariana@example.com',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['reset_url']]);

        $parts = parse_url($response->json('data.reset_url'));
        parse_str($parts['query'] ?? '', $query);
        $token = basename($parts['path'] ?? '');

        $this->postJson('/cliente/redefinir-senha', [
            'email' => $query['email'] ?? 'mariana@example.com',
            'token' => $token,
            'password' => 'Cliente@123456',
            'password_confirmation' => 'Cliente@123456',
        ])->assertOk()
            ->assertJsonPath('status', 'success');

        $this->postJson('/cliente/login', [
            'email' => 'mariana@example.com',
            'password' => 'Cliente@123456',
        ])->assertOk()
            ->assertJsonPath('status', 'success');
    }
}
