<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\SystemNotification;
use App\Services\ApiResponder;
use App\Services\EvolutionGoService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = SystemNotification::query()->latest()->limit(50)->get();
        $summary = [
            'total' => SystemNotification::query()->count(),
            'unread' => SystemNotification::query()->whereNull('read_at')->count(),
            'templates' => NotificationTemplate::query()->count(),
            'logs_today' => NotificationLog::query()->whereDate('created_at', now()->toDateString())->count(),
        ];

        return view('admin.notifications.index', [
            'templates' => NotificationTemplate::query()->orderBy('channel')->orderBy('name')->get(),
            'logs' => NotificationLog::query()->with('template')->latest()->limit(60)->get(),
            'notifications' => $notifications,
            'summary' => $summary,
            'categories' => SystemNotification::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->orderByDesc('total')
                ->get(),
        ]);
    }

    public function createTemplate()
    {
        return view('admin.notifications.create-template');
    }

    public function createWhatsappTest()
    {
        return view('admin.notifications.whatsapp-test');
    }

    public function storeTemplate(Request $request)
    {
        $data = $request->validate([
            'channel' => ['required', 'in:email,whatsapp,push,sistema'],
            'slug' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:180'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);
        $slug = str($data['slug'])->slug()->toString();

        $template = NotificationTemplate::query()->updateOrCreate(
            ['slug' => $slug],
            $data + ['slug' => $slug, 'variables' => [], 'is_active' => true],
        );

        return ApiResponder::success('Template salvo com sucesso.', [
            'template' => $template,
            'redirect' => route('admin.notifications.index', [], false),
        ]);
    }

    public function sendWhatsappTest(Request $request, EvolutionGoService $evolution)
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $result = $evolution->sendText($data['number'], $data['message']);

        NotificationLog::query()->create([
            'channel' => 'whatsapp',
            'recipient' => $data['number'],
            'status' => ($result['status'] ?? null) === 'configuration_required' ? 'configuracao_pendente' : 'processado',
            'message' => $data['message'],
            'payload' => $result,
            'sent_at' => now(),
        ]);

        return ApiResponder::success('Envio WhatsApp processado.', [
            'result' => $result,
            'redirect' => route('admin.notifications.index', [], false),
        ]);
    }

    public function markRead(SystemNotification $notification)
    {
        $notification->update(['read_at' => now()]);

        return ApiResponder::success('Notificacao marcada como lida.');
    }

    public function markAllRead()
    {
        $updated = SystemNotification::query()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return ApiResponder::success('Todas as notificacoes foram marcadas como lidas.', [
            'updated' => $updated,
        ]);
    }
}
