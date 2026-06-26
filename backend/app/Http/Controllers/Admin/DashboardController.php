<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\CalendarEvent;
use App\Models\Customer;
use App\Models\ErpRecord;
use App\Models\FinanceTransaction;
use App\Models\PaymentTransaction;
use App\Models\QuoteRequest;
use App\Models\WafEvent;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $revenue = FinanceTransaction::query()
            ->where('type', 'receita')
            ->whereIn('status', ['pago', 'recebido'])
            ->sum('amount');

        $salesByModule = ErpRecord::query()
            ->select('module_slug', DB::raw('count(*) as total'), DB::raw('coalesce(sum(amount), 0) as receita'))
            ->groupBy('module_slug')
            ->orderByDesc('receita')
            ->limit(8)
            ->get();

        $quoteFunnel = QuoteRequest::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $paymentsByStatus = PaymentTransaction::query()
            ->select('status', DB::raw('coalesce(sum(amount), 0) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $trafficSources = AnalyticsEvent::query()
            ->selectRaw("coalesce(source, 'direto') as source, count(*) as total")
            ->groupByRaw("coalesce(source, 'direto')")
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'clientes' => Customer::count(),
                'leads' => ErpRecord::where('module_slug', 'leads')->count(),
                'receita' => $revenue,
                'eventos' => CalendarEvent::whereDate('starts_at', '>=', now()->toDateString())->count(),
                'waf' => WafEvent::whereDate('created_at', now()->toDateString())->count(),
                'conversoes' => AnalyticsEvent::where('event', 'conversao')->count(),
            ],
            'salesByModule' => $salesByModule,
            'quoteFunnel' => $quoteFunnel,
            'paymentsByStatus' => $paymentsByStatus,
            'trafficSources' => $trafficSources,
            'upcomingEvents' => CalendarEvent::query()->with('source')->whereDate('starts_at', '>=', now()->toDateString())->orderBy('starts_at')->limit(8)->get(),
        ]);
    }
}
