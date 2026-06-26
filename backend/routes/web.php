<?php

use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GatewayController;
use App\Http\Controllers\Admin\Cms\BannerController;
use App\Http\Controllers\Admin\Cms\PageController;
use App\Http\Controllers\Admin\Cms\SeoController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\InternalCronController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\PortalController as ClientPortalController;
use App\Http\Controllers\Client\ReservationsController as ClientReservationsController;
use App\Http\Controllers\Client\QuotesController as ClientQuotesController;
use App\Http\Controllers\Client\PaymentsController as ClientPaymentsController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;

use App\Http\Controllers\InstallController;
use App\Http\Controllers\PaymentReturnController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('instalar', [InstallController::class, 'index'])->name('install.index');
Route::post('instalar', [InstallController::class, 'run'])->name('install.run');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('pagamento/retorno/{gateway}/{transaction}', [PaymentReturnController::class, 'show'])->name('payments.return');

Route::prefix('cliente')->name('client.')->group(function () {
    Route::middleware('guest:customer')->group(function () {
        Route::get('login', [ClientAuthController::class, 'login'])->name('login');
        Route::post('login', [ClientAuthController::class, 'authenticate'])->name('login.store')->middleware('throttle:5,1');
        Route::get('cadastro', [ClientAuthController::class, 'register'])->name('register');
        Route::post('cadastro', [ClientAuthController::class, 'store'])->name('register.store')->middleware('throttle:10,1');
        Route::get('recuperar-senha', [ClientAuthController::class, 'forgot'])->name('password.request');
        Route::post('recuperar-senha', [ClientAuthController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
        Route::get('redefinir-senha/{token}', [ClientAuthController::class, 'reset'])->name('password.reset');
        Route::post('redefinir-senha', [ClientAuthController::class, 'updatePassword'])->name('password.update')->middleware('throttle:5,1');
    });

    Route::middleware('auth:customer')->group(function () {
        Route::get('/', [ClientPortalController::class, 'index'])->name('dashboard');
        Route::post('logout', [ClientAuthController::class, 'logout'])->name('logout');
        Route::post('tema', [ClientPortalController::class, 'updateTheme'])->name('theme.update');
        Route::get('notificacoes', [ClientPortalController::class, 'notifications'])->name('notifications.index');
        Route::post('notificacoes/{notification}/lida', [ClientPortalController::class, 'markRead'])->name('notifications.read');
        Route::post('notificacoes/lidas', [ClientPortalController::class, 'markAllRead'])->name('notifications.read-all');

        Route::get('reservas', [ClientReservationsController::class, 'index'])->name('reservations.index');
        Route::get('reservas/{reservation}', [ClientReservationsController::class, 'show'])->name('reservations.show');

        Route::get('orcamentos', [ClientQuotesController::class, 'index'])->name('quotes.index');
        Route::get('orcamentos/{quote}', [ClientQuotesController::class, 'show'])->name('quotes.show');

        Route::get('pagamentos', [ClientPaymentsController::class, 'index'])->name('payments.index');

        Route::get('perfil', [ClientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('perfil', [ClientProfileController::class, 'update'])->name('profile.update');
        Route::post('perfil/upload-avatar', [ClientProfileController::class, 'uploadAvatar'])->name('profile.upload-avatar');
        Route::put('perfil/senha', [ClientProfileController::class, 'updatePassword'])->name('profile.password');
    });

});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('modulos/{module}', [ModuleController::class, 'index'])->name('modules.index');
    Route::get('modulos/{module}/data', [ModuleController::class, 'data'])->name('modules.data');
    Route::get('modulos/{module}/cadastrar', [ModuleController::class, 'create'])->name('modules.create');
    Route::post('modulos/{module}', [ModuleController::class, 'store'])->name('modules.store');
    Route::get('modulos/{module}/{record}', [ModuleController::class, 'show'])->name('modules.show');
    Route::get('modulos/{module}/{record}/editar', [ModuleController::class, 'edit'])->name('modules.edit');
    Route::put('modulos/{module}/{record}', [ModuleController::class, 'update'])->name('modules.update');
    Route::delete('modulos/{module}/{record}', [ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::post('modulos/upload-image', [ModuleController::class, 'uploadImage'])->name('modules.upload-image');

    Route::get('calendario', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('calendario/eventos', [CalendarController::class, 'events'])->name('calendar.events');
    Route::post('calendario/eventos', [CalendarController::class, 'store'])->name('calendar.store');
    Route::put('calendario/eventos/{event}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('calendario/eventos/{event}', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    Route::get('uploads', [UploadController::class, 'index'])->name('uploads.index');
    Route::get('uploads/enviar', [UploadController::class, 'create'])->name('uploads.create');
    Route::post('uploads', [UploadController::class, 'store'])->name('uploads.store');
    Route::delete('uploads/{asset}', [UploadController::class, 'destroy'])->name('uploads.destroy');

    Route::get('configuracoes/aparencia', [SettingsController::class, 'appearance'])->name('settings.appearance');
    Route::post('configuracoes/aparencia', [SettingsController::class, 'updateAppearance'])->name('settings.appearance.update');
    Route::post('configuracoes/upload-image', [SettingsController::class, 'uploadImage'])->name('settings.upload-image');
    Route::get('configuracoes', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('configuracoes/gerais', [SettingsController::class, 'updateGeneral'])->name('settings.general.update');
    Route::put('configuracoes/sistema', [SettingsController::class, 'updateSystem'])->name('settings.system.update');
    Route::put('configuracoes/email', [SettingsController::class, 'updateEmail'])->name('settings.email.update');
    Route::get('configuracoes/cadastrar', [SettingsController::class, 'create'])->name('settings.create');
    Route::post('configuracoes', [SettingsController::class, 'store'])->name('settings.store');
    Route::put('configuracoes/{setting}', [SettingsController::class, 'update'])->name('settings.update');
    Route::delete('configuracoes/{setting}', [SettingsController::class, 'destroy'])->name('settings.destroy');
    Route::post('tema', [SettingsController::class, 'updateTheme'])->name('theme.update');

    Route::get('seguranca', [SecurityController::class, 'index'])->name('security.index');
    Route::get('seguranca/waf/cadastrar', [SecurityController::class, 'createRule'])->name('security.waf.create');
    Route::post('seguranca/waf', [SecurityController::class, 'storeRule'])->name('security.waf.store');

    Route::get('analytics', AnalyticsController::class)->name('analytics.index');
    Route::get('logs-auditoria', LogController::class)->name('logs.index');
    Route::get('integracoes', IntegrationController::class)->name('integrations.index');
    Route::get('integracoes/gateways', [GatewayController::class, 'index'])->name('gateways.index');
    Route::get('integracoes/gateways/cadastrar', [GatewayController::class, 'create'])->name('gateways.create');
    Route::post('integracoes/gateways', [GatewayController::class, 'store'])->name('gateways.store');
    Route::get('integracoes/gateways/{gateway}/editar', [GatewayController::class, 'edit'])->name('gateways.edit');
    Route::put('integracoes/gateways/{gateway}', [GatewayController::class, 'update'])->name('gateways.update');
    Route::post('integracoes/gateways/{gateway}/ativar', [GatewayController::class, 'activate'])->name('gateways.activate');
    Route::post('integracoes/gateways/{gateway}/testar', [GatewayController::class, 'test'])->name('gateways.test');

    Route::get('crons', [InternalCronController::class, 'index'])->name('crons.index');
    Route::get('crons/cadastrar', [InternalCronController::class, 'create'])->name('crons.create');
    Route::post('crons', [InternalCronController::class, 'store'])->name('crons.store');
    Route::get('crons/{task}/editar', [InternalCronController::class, 'edit'])->name('crons.edit');
    Route::put('crons/{task}', [InternalCronController::class, 'update'])->name('crons.update');
    Route::post('crons/{task}/executar', [InternalCronController::class, 'run'])->name('crons.run');

    Route::get('operacao', [OperationsController::class, 'index'])->name('operations.index');
    Route::get('operacao/reservas/cadastrar', [OperationsController::class, 'createReservationForm'])->name('operations.reservations.create');
    Route::post('operacao/reservas', [OperationsController::class, 'createReservation'])->name('operations.reservations.store');
    Route::get('operacao/pagamentos/cadastrar', [OperationsController::class, 'createPaymentForm'])->name('operations.payments.create');
    Route::post('operacao/pagamentos', [OperationsController::class, 'createPayment'])->name('operations.payments.store');
    Route::get('operacao/orcamentos/{quote}/editar', [OperationsController::class, 'editQuote'])->name('operations.quotes.edit');
    Route::put('operacao/orcamentos/{quote}', [OperationsController::class, 'updateQuote'])->name('operations.quotes.update');

    Route::get('notificacoes', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notificacoes/templates/cadastrar', [NotificationController::class, 'createTemplate'])->name('notifications.templates.create');
    Route::post('notificacoes/templates', [NotificationController::class, 'storeTemplate'])->name('notifications.templates.store');
    Route::get('notificacoes/whatsapp-teste', [NotificationController::class, 'createWhatsappTest'])->name('notifications.whatsapp.create');
    Route::post('notificacoes/whatsapp-teste', [NotificationController::class, 'sendWhatsappTest'])->name('notifications.whatsapp.test');
    Route::post('notificacoes/lidas', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('notificacoes/{notification}/lida', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('manutencao', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('manutencao/editar', [MaintenanceController::class, 'edit'])->name('maintenance.edit');
    Route::post('manutencao', [MaintenanceController::class, 'update'])->name('maintenance.update');
    Route::get('manutencao/liberacoes/cadastrar', [MaintenanceController::class, 'createRule'])->name('maintenance.rules.create');
    Route::post('manutencao/liberacoes', [MaintenanceController::class, 'storeRule'])->name('maintenance.rules.store');

    Route::prefix('site')->name('cms.')->group(function () {
        Route::get('banners', [BannerController::class, 'index'])->name('banners.index');
        Route::get('banners/cadastrar', [BannerController::class, 'create'])->name('banners.create');
        Route::post('banners', [BannerController::class, 'store'])->name('banners.store');
        Route::get('banners/{banner}/editar', [BannerController::class, 'edit'])->name('banners.edit');
        Route::put('banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
        Route::delete('banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
        Route::post('banners/upload-image', [BannerController::class, 'uploadImage'])->name('banners.upload-image');

        Route::get('paginas', [PageController::class, 'index'])->name('pages.index');
        Route::get('paginas/cadastrar', [PageController::class, 'create'])->name('pages.create');
        Route::post('paginas', [PageController::class, 'store'])->name('pages.store');
        Route::get('paginas/{page}/editar', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('paginas/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::delete('paginas/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('seo', [SeoController::class, 'update'])->name('seo.update');
    });
});
