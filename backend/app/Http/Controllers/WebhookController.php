<?php

namespace App\Http\Controllers;

use App\Models\IntegrationWebhookLog;
use App\Services\ApiResponder;
use App\Services\DynamicWebhookProcessor;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(private readonly DynamicWebhookProcessor $processor)
    {
    }

    public function mercadopago(Request $request)
    {
        $this->processor->process('mercadopago', $request);

        return ApiResponder::success('Webhook Mercado Pago recebido.');
    }

    public function evolution(Request $request)
    {
        IntegrationWebhookLog::query()->create([
            'provider' => 'evolution',
            'event_type' => $request->input('event') ?: $request->input('type'),
            'external_id' => (string) ($request->input('key.id') ?: $request->input('id')),
            'headers' => $request->headers->all(),
            'payload' => $request->all(),
            'status' => 'processed',
            'processed_at' => now(),
        ]);

        return ApiResponder::success('Webhook Evolution recebido.');
    }

    public function dynamic(Request $request, string $gateway)
    {
        $log = $this->processor->process($gateway, $request);

        return ApiResponder::success('Webhook dinamico recebido.', [
            'log_id' => $log->id,
            'status' => $log->status,
        ]);
    }
}
