<?php

namespace App\Services;

use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentGatewayManager
{
    public function __construct(private readonly MercadoPagoCheckoutService $mercadoPago)
    {
    }

    public function defaultGateway(?string $code = null): PaymentGateway
    {
        $query = PaymentGateway::query()->where('is_active', true);

        if ($code) {
            $gateway = (clone $query)->where('code', $code)->first();
            if ($gateway) {
                return $gateway;
            }
        }

        return (clone $query)->where('is_default', true)->first()
            ?: (clone $query)->orderBy('sort_order')->firstOrFail();
    }

    /** @param array<string, mixed> $data */
    public function createPayment(array $data): PaymentTransaction
    {
        $gateway = $this->defaultGateway($data['gateway'] ?? null);
        $data['gateway'] = $gateway->code;
        $data['payment_gateway_id'] = $gateway->id;

        return match ($gateway->provider) {
            'mercadopago' => $this->mercadoPago->createTransparentPayment($data, $gateway),
            'asaas' => $this->createAsaasPayment($gateway, $data),
            default => $this->createLocalPayment($gateway, $data),
        };
    }

    /** @param array<string, mixed> $data */
    private function createAsaasPayment(PaymentGateway $gateway, array $data): PaymentTransaction
    {
        $payload = [
            'billingType' => $this->asaasBillingType((string) $data['method']),
            'value' => (float) $data['amount'],
            'description' => (string) ($data['description'] ?? 'Reserva Role Carioca Viagens'),
            'externalReference' => (string) ($data['external_reference'] ?? 'RCV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5))),
            'dueDate' => now()->addDays((int) $gateway->setting('due_days', 3))->toDateString(),
            'customer' => (string) ($data['asaas_customer_id'] ?? $gateway->setting('default_customer_id', '')),
        ];

        $transaction = $this->baseTransaction($gateway, $data, [
            'external_reference' => $payload['externalReference'],
            'request_payload' => $payload,
        ]);

        $token = $gateway->credential('access_token');
        if (! $token || ! $payload['customer']) {
            $transaction->update([
                'status' => 'configuration_required',
                'response_payload' => [
                    'message' => 'Configure access_token e customer padrao do Asaas no gateway.',
                ],
            ]);

            return $transaction->fresh();
        }

        $baseUrl = $gateway->setting('base_url', $gateway->environment === 'production' ? 'https://api.asaas.com/v3' : 'https://sandbox.asaas.com/api/v3');
        $response = Http::withHeaders(['access_token' => $token])
            ->acceptJson()
            ->post(rtrim((string) $baseUrl, '/').'/payments', $payload);

        $body = $response->json() ?: ['raw' => $response->body()];

        $transaction->update([
            'status' => $response->failed() ? 'failed' : strtolower((string) ($body['status'] ?? 'pending')),
            'gateway_payment_id' => isset($body['id']) ? (string) $body['id'] : null,
            'checkout_url' => $body['invoiceUrl'] ?? $body['bankSlipUrl'] ?? null,
            'ticket_url' => $body['bankSlipUrl'] ?? null,
            'response_payload' => $body,
            'return_url' => route('payments.return', [$gateway->code, $transaction], false),
        ]);

        return $transaction->fresh();
    }

    /** @param array<string, mixed> $data */
    private function createLocalPayment(PaymentGateway $gateway, array $data): PaymentTransaction
    {
        $reference = (string) ($data['external_reference'] ?? 'RCV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5)));
        $transaction = $this->baseTransaction($gateway, $data, [
            'external_reference' => $reference,
            'status' => $gateway->provider === 'cartao_manual' ? 'manual_review' : 'pending',
            'request_payload' => [
                'provider' => $gateway->provider,
                'instructions' => $gateway->setting('instructions'),
            ],
            'response_payload' => [
                'message' => 'Gateway local registrado. Confirme o pagamento pelo retorno, webhook ou conciliacao.',
            ],
            'return_url' => route('payments.return', [$gateway->code, '__TRANSACTION__'], false),
        ]);

        $transaction->update([
            'return_url' => route('payments.return', [$gateway->code, $transaction], false),
            'checkout_url' => $gateway->setting('checkout_url'),
            'pix_qr_code' => $gateway->provider === 'pix_proprio' ? $gateway->setting('pix_key') : null,
            'ticket_url' => $gateway->provider === 'boleto_proprio' ? $gateway->setting('boleto_url') : null,
        ]);

        return $transaction->fresh();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $extra
     */
    private function baseTransaction(PaymentGateway $gateway, array $data, array $extra = []): PaymentTransaction
    {
        return PaymentTransaction::query()->create(array_merge([
            'reservation_id' => $data['reservation_id'] ?? null,
            'customer_id' => $data['customer_id'] ?? null,
            'finance_transaction_id' => $data['finance_transaction_id'] ?? null,
            'payment_gateway_id' => $gateway->id,
            'gateway' => $gateway->code,
            'method' => $data['method'],
            'status' => 'pending',
            'amount' => $data['amount'],
            'installments' => $data['installments'] ?? 1,
            'payer_email' => $data['payer_email'] ?? null,
            'payer_document' => preg_replace('/\D/', '', (string) ($data['payer_document'] ?? '')),
            'metadata' => [
                'gateway_provider' => $gateway->provider,
                'description' => $data['description'] ?? null,
            ],
        ], $extra));
    }

    private function asaasBillingType(string $method): string
    {
        return match ($method) {
            'pix' => 'PIX',
            'boleto' => 'BOLETO',
            'cartao' => 'CREDIT_CARD',
            default => 'UNDEFINED',
        };
    }
}
