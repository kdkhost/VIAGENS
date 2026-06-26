<?php

use App\Models\CalendarEvent;
use App\Models\IntegrationWebhookLog;
use App\Models\NotificationLog;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\Reservation;
use App\Models\SystemNotification;
use App\Models\User;
use App\Services\EvolutionGoService;
use App\Services\InternalCronRunner;
use App\Services\TemplateMailer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('system:install', function () {
    $this->call('migrate', ['--force' => true]);
    $this->call('db:seed', ['--force' => true]);

    $this->call('storage:link');
    $this->call('optimize:clear');
    $this->info('Sistema instalado com sucesso.');
})->purpose('Instala o ERP com migrations, seeders, storage e limpeza de cache.');

Artisan::command('system:changelog {title} {--category=Changed} {--description=}', function (string $title) {
    $category = (string) $this->option('category');
    $rootChangelog = dirname(base_path()).DIRECTORY_SEPARATOR.'CHANGELOG.md';
    $date = now()->format('Y-m-d H:i');
    $description = (string) $this->option('description');
    $entry = "- {$date} - {$title}".($description ? " - {$description}" : '')."\n";

    if (! File::exists($rootChangelog)) {
        File::put($rootChangelog, "# Changelog\n\nAll notable changes to this project will be documented in this file.\n\n## [Unreleased]\n\n### Added\n\n### Changed\n\n### Fixed\n\n### Removed\n\n### Security\n");
    }

    $contents = File::get($rootChangelog);
    $heading = "### {$category}";
    $contents = str_contains($contents, $heading)
        ? str_replace($heading."\n", $heading."\n".$entry, $contents)
        : str_replace("## [Unreleased]\n", "## [Unreleased]\n\n{$heading}\n{$entry}", $contents);
    File::put($rootChangelog, $contents);

    if (Schema::hasTable('changelog_entries')) {
        \App\Models\ChangelogEntry::query()->create([
            'version' => 'Unreleased',
            'category' => $category,
            'title' => $title,
            'description' => $description ?: null,
        ]);
    }

    $this->info('Changelog atualizado.');
})->purpose('Registra uma alteracao no CHANGELOG.md e no banco.');

Artisan::command('internal-cron:run {--limit=10}', function (InternalCronRunner $runner) {
    $runs = $runner->runDue((int) $this->option('limit'));

    $this->info(count($runs).' tarefa(s) processada(s).');
    foreach ($runs as $run) {
        $this->line($run->task_slug.' => '.$run->status);
    }

    return 0;
})->purpose('Executa as tarefas internas vencidas configuradas no painel.');

Artisan::command('internal-cron:daemon {--sleep=30} {--max-runs=0} {--limit=10}', function (InternalCronRunner $runner) {
    $sleep = max(5, (int) $this->option('sleep'));
    $maxRuns = max(0, (int) $this->option('max-runs'));
    $cycles = 0;

    $this->info('Daemon de cron interno iniciado. Interrompa com Ctrl+C.');
    while ($maxRuns === 0 || $cycles < $maxRuns) {
        $cycles++;
        $runs = $runner->runDue((int) $this->option('limit'));
        $this->line(now()->format('Y-m-d H:i:s').' - ciclo '.$cycles.' - '.count($runs).' tarefa(s).');

        if ($maxRuns !== 0 && $cycles >= $maxRuns) {
            break;
        }

        sleep($sleep);
    }

    return 0;
})->purpose('Mantem um processo interno executando tarefas configuraveis sem depender de visitas ao site.');

Artisan::command('payments:sync-pending {--limit=50}', function () {
    $transactions = PaymentTransaction::query()
        ->with('paymentGateway')
        ->whereIn('status', ['pending', 'in_process', 'configuration_required'])
        ->latest()
        ->limit((int) $this->option('limit'))
        ->get();

    $updated = 0;
    foreach ($transactions as $transaction) {
        $gateway = $transaction->paymentGateway ?: PaymentGateway::query()->where('code', $transaction->gateway)->first();

        if ($transaction->expires_at && $transaction->expires_at->isPast() && ! in_array($transaction->status, ['approved', 'paid'], true)) {
            $transaction->update(['status' => 'expired']);
            $updated++;
            continue;
        }

        if (! $gateway || ! $transaction->gateway_payment_id) {
            continue;
        }

        $token = $gateway->credential('access_token');
        if (! $token) {
            continue;
        }

        $payload = null;
        if ($gateway->provider === 'mercadopago') {
            $baseUrl = rtrim((string) $gateway->setting('base_url', config('services.mercadopago.base_url', 'https://api.mercadopago.com')), '/');
            $response = Http::withToken((string) $token)->acceptJson()->get($baseUrl.'/v1/payments/'.$transaction->gateway_payment_id);
            $payload = $response->json();
        }

        if ($gateway->provider === 'asaas') {
            $baseUrl = rtrim((string) $gateway->setting('base_url', $gateway->environment === 'production' ? 'https://api.asaas.com/v3' : 'https://sandbox.asaas.com/api/v3'), '/');
            $response = Http::withHeaders(['access_token' => (string) $token])->acceptJson()->get($baseUrl.'/payments/'.$transaction->gateway_payment_id);
            $payload = $response->json();
        }

        if (! is_array($payload) || empty($payload['status'])) {
            continue;
        }

        $status = strtolower((string) $payload['status']);
        $transaction->update([
            'status' => match ($status) {
                'approved', 'received', 'confirmed' => 'approved',
                'rejected' => 'failed',
                default => $status,
            },
            'paid_at' => in_array($status, ['approved', 'received', 'confirmed'], true) ? now() : $transaction->paid_at,
            'response_payload' => array_merge($transaction->response_payload ?? [], ['sync' => $payload]),
        ]);
        $updated++;

        if (in_array($transaction->fresh()->status, ['approved', 'paid'], true) && $transaction->reservation_id) {
            $reservation = Reservation::query()->find($transaction->reservation_id);
            if ($reservation) {
                $paid = PaymentTransaction::query()
                    ->where('reservation_id', $reservation->id)
                    ->whereIn('status', ['approved', 'paid'])
                    ->sum('amount');

                $reservation->update([
                    'paid_amount' => $paid,
                    'status' => $paid >= (float) $reservation->gross_amount ? 'confirmada' : 'parcial',
                ]);
            }
        }
    }

    $this->info($updated.' pagamento(s) sincronizado(s).');
    return 0;
})->purpose('Sincroniza pagamentos pendentes com gateways configurados.');

Artisan::command('webhooks:process-pending {--limit=100}', function () {
    $logs = IntegrationWebhookLog::query()
        ->where('status', 'received')
        ->oldest()
        ->limit((int) $this->option('limit'))
        ->get();

    foreach ($logs as $log) {
        $log->update([
            'status' => 'processed_async',
            'processed_at' => now(),
            'payload' => array_merge($log->payload ?? [], ['cron_note' => 'Evento revisado pela central interna.']),
        ]);
    }

    $this->info($logs->count().' webhook(s) pendente(s) revisado(s).');
    return 0;
})->purpose('Revisa webhooks recebidos que ainda estavam pendentes.');

Artisan::command('notifications:dispatch-queue {--limit=50}', function (EvolutionGoService $evolution, TemplateMailer $mailer) {
    $logs = NotificationLog::query()
        ->with('template')
        ->where('status', 'pendente')
        ->oldest()
        ->limit((int) $this->option('limit'))
        ->get();

    foreach ($logs as $log) {
        try {
            if ($log->channel === 'whatsapp') {
                $response = $evolution->sendText($log->recipient, (string) $log->message);
                $log->update(['status' => $response['status'] ?? 'enviado', 'sent_at' => now(), 'payload' => array_merge($log->payload ?? [], ['response' => $response])]);
                continue;
            }

            if ($log->channel === 'email' && $log->template && filter_var($log->recipient, FILTER_VALIDATE_EMAIL)) {
                $mailer->send($log->template, $log->recipient, null, $log->payload['variables'] ?? []);
                $log->update(['status' => 'enviado', 'sent_at' => now()]);
                continue;
            }

            $log->update(['status' => 'configuration_required']);
        } catch (\Throwable $exception) {
            $log->update(['status' => 'failed', 'payload' => array_merge($log->payload ?? [], ['error' => $exception->getMessage()])]);
        }
    }

    $this->info($logs->count().' notificacao(oes) processada(s).');
    return 0;
})->purpose('Processa logs pendentes de e-mail e WhatsApp via templates.');

Artisan::command('calendar:send-reminders {--hours=24}', function () {
    $events = CalendarEvent::query()
        ->with('source')
        ->whereBetween('starts_at', [now(), now()->addHours((int) $this->option('hours'))])
        ->orderBy('starts_at')
        ->get()
        ->filter(fn (CalendarEvent $event) => empty($event->metadata['reminder_sent_at']));

    $admins = User::query()->whereHas('roles', fn ($query) => $query->where('name', 'Super Administrador'))->get();

    foreach ($events as $event) {
        foreach ($admins as $admin) {
            SystemNotification::query()->create([
                'notifiable_type' => User::class,
                'notifiable_id' => $admin->id,
                'category' => 'calendario',
                'title' => 'Lembrete de agenda',
                'message' => $event->title.' em '.$event->starts_at->format('d/m/Y H:i').'.',
                'url' => route('admin.calendar.index', [], false),
                'metadata' => ['calendar_event_id' => $event->id],
            ]);
        }

        $event->update(['metadata' => array_merge($event->metadata ?? [], ['reminder_sent_at' => now()->toDateTimeString()])]);
    }

    $this->info($events->count().' lembrete(s) de calendario criado(s).');
    return 0;
})->purpose('Cria lembretes administrativos para eventos proximos do calendario.');
