<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\Customer;
use App\Models\PaymentTransaction;
use App\Models\QuoteRequest;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function __invoke()
    {
        $revenueByMethod = PaymentTransaction::query()
            ->select('method', DB::raw('coalesce(sum(amount), 0) as total'))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $quoteFunnel = QuoteRequest::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $eventsBySource = AnalyticsEvent::query()
            ->selectRaw("coalesce(source, 'direto') as source, count(*) as total")
            ->groupByRaw("coalesce(source, 'direto')")
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $eventsByCampaign = AnalyticsEvent::query()
            ->selectRaw("coalesce(campaign, 'sem campanha') as campaign, count(*) as total")
            ->groupByRaw("coalesce(campaign, 'sem campanha')")
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $eventsByType = AnalyticsEvent::query()
            ->select('event', DB::raw('count(*) as total'))
            ->groupBy('event')
            ->orderByDesc('total')
            ->get();

        return view('admin.analytics.index', [
            'stats' => [
                'visitas' => AnalyticsEvent::query()->where('event', 'visita')->count(),
                'conversoes' => AnalyticsEvent::query()->where('event', 'conversao')->count(),
                'leads' => QuoteRequest::query()->count(),
                'clientes' => Customer::query()->count(),
                'reservas' => Reservation::query()->count(),
                'receita' => PaymentTransaction::query()->whereIn('status', ['approved', 'paid', 'recebido'])->sum('amount'),
                'ticket_medio' => PaymentTransaction::query()->avg('amount') ?: 0,
            ],
            'events' => AnalyticsEvent::query()->latest()->limit(80)->get(),
            'revenueByMethod' => $revenueByMethod,
            'quoteFunnel' => $quoteFunnel,
            'eventsBySource' => $eventsBySource,
            'eventsByCampaign' => $eventsByCampaign,
            'eventsByType' => $eventsByType,
        ]);
    }
}
