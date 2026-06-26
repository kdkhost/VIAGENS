<?php

namespace App\Services;

use App\Models\FinanceTransaction;
use App\Models\GatewayWebhookRule;
use App\Models\IntegrationWebhookLog;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DynamicWebhookProcessor
{
    public function process(string $gatewayCode, Request $request): IntegrationWebhookLog
    {
        $gateway = PaymentGateway::query()
            ->where('code', $gatewayCode)
            ->orWhere('provider', $gatewayCode)
            ->first();

        $provider = $gateway?->provider ?: $gatewayCode;
        $payload = $request->all();
        $eventType = (string) (data_get($payload, 'type') ?: data_get($payload, 'event') ?: data_get($payload, 'action') ?: data_get($payload, 'notification_type') ?: 'webhook');
        $rule = $this->rule($provider, $eventType, $gateway);
        $externalId = $this->externalId($payload, $rule);

        $log = IntegrationWebhookLog::query()->create([
            'provider' => $provider,
            'event_type' => $eventType,
            'external_id' => $externalId,
            'headers' => $request->headers->all(),
            'payload' => $payload,
        ]);

        try {
            $transaction = $this->paymentTransaction($provider, $externalId, $payload, $rule, $gateway);

            if ($transaction && (! $rule || $rule->action === 'update_payment_status')) {
                $status = $this->mappedStatus($payload, $rule);
                $transaction->update([
                    'status' => $status,
                    'paid_at' => in_array($status, ['approved', 'paid', 'recebido', 'confirmed'], true) ? now() : $transaction->paid_at,
                    'response_payload' => array_merge($transaction->response_payload ?? [], ['last_webhook' => $payload]),
                ]);

                $this->syncReservationAndFinance($transaction);
            }

            $log->update(['processed_at' => now(), 'status' => $transaction ? 'processed' : 'unmatched']);
        } catch (\Throwable $exception) {
            $log->update([
                'processed_at' => now(),
                'status' => 'failed',
                'payload' => array_merge($payload, ['processing_error' => $exception->getMessage()]),
            ]);
        }

        return $log->fresh();
    }

    private function rule(string $provider, string $eventType, ?PaymentGateway $gateway): ?GatewayWebhookRule
    {
        return GatewayWebhookRule::query()
            ->where('is_active', true)
            ->where('provider', $provider)
            ->where(function ($query) use ($eventType) {
                $query->whereNull('event_type')->orWhere('event_type', $eventType);
            })
            ->when($gateway, fn ($query) => $query->where(function ($nested) use ($gateway) {
                $nested->whereNull('payment_gateway_id')->orWhere('payment_gateway_id', $gateway->id);
            }))
            ->latest('payment_gateway_id')
            ->first();
    }

    /** @param array<string, mixed> $payload */
    private function externalId(array $payload, ?GatewayWebhookRule $rule): string
    {
        $field = $rule?->reference_field ?: 'data.id';

        return (string) (
            data_get($payload, $field)
            ?: data_get($payload, 'id')
            ?: data_get($payload, 'payment.id')
            ?: data_get($payload, 'resource.id')
            ?: data_get($payload, 'external_reference')
            ?: data_get($payload, 'externalReference')
            ?: ''
        );
    }

    /** @param array<string, mixed> $payload */
    private function paymentTransaction(string $provider, string $externalId, array $payload, ?GatewayWebhookRule $rule, ?PaymentGateway $gateway): ?PaymentTransaction
    {
        $query = PaymentTransaction::query();

        if ($gateway) {
            $query->where(function ($nested) use ($gateway, $provider) {
                $nested->where('payment_gateway_id', $gateway->id)
                    ->orWhere('gateway', $gateway->code)
                    ->orWhere('gateway', $provider);
            });
        } else {
            $query->where('gateway', $provider);
        }

        $externalReference = (string) (data_get($payload, 'external_reference') ?: data_get($payload, 'externalReference') ?: data_get($payload, 'payment.externalReference') ?: '');

        if ($externalId === '' && $externalReference === '') {
            return null;
        }

        return $query->where(function ($nested) use ($externalId, $externalReference) {
            if ($externalId !== '') {
                $nested->where('gateway_payment_id', $externalId);
            }

            if ($externalReference !== '') {
                $externalId !== ''
                    ? $nested->orWhere('external_reference', $externalReference)
                    : $nested->where('external_reference', $externalReference);
            }
        })->latest()->first();
    }

    /** @param array<string, mixed> $payload */
    private function mappedStatus(array $payload, ?GatewayWebhookRule $rule): string
    {
        $raw = (string) (
            ($rule?->status_field ? data_get($payload, $rule->status_field) : null)
            ?: data_get($payload, 'status')
            ?: data_get($payload, 'payment.status')
            ?: data_get($payload, 'data.status')
            ?: 'webhook_received'
        );

        $mapping = $rule?->status_mapping ?: [
            'approved' => 'approved',
            'paid' => 'paid',
            'confirmed' => 'paid',
            'received' => 'paid',
            'pending' => 'pending',
            'rejected' => 'failed',
            'cancelled' => 'canceled',
            'canceled' => 'canceled',
            'overdue' => 'overdue',
        ];

        return (string) ($mapping[$raw] ?? strtolower($raw ?: 'webhook_received'));
    }

    private function syncReservationAndFinance(PaymentTransaction $transaction): void
    {
        if (! in_array($transaction->status, ['approved', 'paid', 'recebido', 'confirmed'], true)) {
            return;
        }

        if ($transaction->reservation_id) {
            $reservation = Reservation::query()->find($transaction->reservation_id);
            if ($reservation) {
                $paid = PaymentTransaction::query()
                    ->where('reservation_id', $reservation->id)
                    ->whereIn('status', ['approved', 'paid', 'recebido', 'confirmed'])
                    ->sum('amount');

                $reservation->update([
                    'paid_amount' => $paid,
                    'status' => $paid >= (float) $reservation->gross_amount ? 'confirmada' : 'parcial',
                ]);
            }
        }

        if ($transaction->finance_transaction_id) {
            FinanceTransaction::query()->whereKey($transaction->finance_transaction_id)->update([
                'status' => 'recebido',
                'paid_at' => now()->toDateString(),
                'gateway_reference' => $transaction->gateway_payment_id ?: $transaction->external_reference,
            ]);
        }
    }
}
