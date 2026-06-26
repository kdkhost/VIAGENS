<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\Reservation;
use App\Models\SystemNotification;
use App\Services\ApiResponder;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index()
    {
        $customer = auth('customer')->user();

        return view('client.dashboard', [
            'customer' => $customer,
            'reservations' => Reservation::query()->where('customer_id', $customer->id)->latest()->get(),
            'quotes' => QuoteRequest::query()->where('customer_id', $customer->id)->latest()->get(),
        ]);
    }

    public function updateTheme(Request $request)
    {
        $data = $request->validate([
            'theme' => ['required', 'in:light,dark'],
        ]);

        $request->user('customer')->forceFill([
            'preferred_theme' => $data['theme'],
        ])->save();

        return ApiResponder::success('Tema atualizado com sucesso.', [
            'theme' => $data['theme'],
        ]);
    }

    public function notifications()
    {
        $customer = auth('customer')->user();

        $notifications = SystemNotification::query()
            ->where('notifiable_type', get_class($customer))
            ->where('notifiable_id', $customer->id)
            ->latest()
            ->limit(10)
            ->get();

        $unreadCount = SystemNotification::query()
            ->where('notifiable_type', get_class($customer))
            ->where('notifiable_id', $customer->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markRead(SystemNotification $notification)
    {
        $customer = auth('customer')->user();

        if ($notification->notifiable_type === get_class($customer) && $notification->notifiable_id === $customer->id) {
            $notification->update(['read_at' => now()]);
            return ApiResponder::success('Notificacao marcada como lida.');
        }

        return ApiResponder::error('Nao autorizado.', [], 403);
    }

    public function markAllRead()
    {
        $customer = auth('customer')->user();

        $updated = SystemNotification::query()
            ->where('notifiable_type', get_class($customer))
            ->where('notifiable_id', $customer->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return ApiResponder::success('Todas as notificacoes foram marcadas como lidas.', [
            'updated' => $updated,
        ]);
    }
}
