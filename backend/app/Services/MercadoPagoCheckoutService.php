<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MercadoPagoCheckoutService
{
    /** @param array<string, mixed> $data */
    public function createTransparentPayment(array $data, ?PaymentGateway $gateway = null): PaymentTransaction
    {
        $payload = $this->payload($data, $gateway);

        $transaction = PaymentTransaction::query()->create([
            'reservation_id' => $data['reservation_id'] ?? null,
            'customer_id' => $data['customer_id'] ?? null,
            'finance_transaction_id' => $data['finance_transaction_id'] ?? null,
            'payment_gateway_id' => $gateway?->id ?? $data['payment_gateway_id'] ?? null,
            'gateway' => $gateway?->code ?? 'mercadopago',
            'method' => $data['method'],
            'status' => 'pending',
            'amount' => $data['amount'],
            'installments' => $data['installments'] ?? 1,
            'external_reference' => $payload['external_reference'],
            'payer_email' => $payload['payer']['email'] ?? null,
            'payer_document' => $payload['payer']['identification']['number'] ?? null,
            'request_payload' => $payload,
            'return_url' => route('payments.return', [$gateway?->code ?? 'mercadopago', '__TRANSACTION__'], false),
        ]);

        $token = $gateway?->credential('access_token') ?: config('services.mercadopago.access_token');
        if (! $token) {
            $transaction->update([
                'status' => 'configuration_required',
                'response_payload' => [
                    'message' => 'Configure MERCADOPAGO_ACCESS_TOKEN para processar pagamentos reais.',
                ],
            ]);

            return $transaction;
        }

        $baseUrl = $gateway?->setting('base_url') ?: config('services.mercadopago.base_url');
        $response = Http::withToken((string) $token)
            ->withHeaders(['X-Idempotency-Key' => (string) Str::uuid()])
            ->acceptJson()
            ->post(rtrim((string) $baseUrl, '/').'/v1/payments', $payload);

        $body = $response->json() ?: ['raw' => $response->body()];

        if ($response->failed()) {
            $transaction->update([
                'status' => 'failed',
                'response_payload' => $body,
            ]);

            throw new RuntimeException($body['message'] ?? 'Falha ao processar pagamento no Mercado Pago.');
        }

        $transaction->update([
            'status' => $body['status'] ?? 'pending',
            'gateway_payment_id' => isset($body['id']) ? (string) $body['id'] : null,
            'pix_qr_code' => $body['point_of_interaction']['transaction_data']['qr_code'] ?? null,
            'pix_qr_code_base64' => $body['point_of_interaction']['transaction_data']['qr_code_base64'] ?? null,
            'ticket_url' => $body['transaction_details']['external_resource_url'] ?? null,
            'checkout_url' => $body['transaction_details']['external_resource_url'] ?? null,
            'return_url' => route('payments.return', [$gateway?->code ?? 'mercadopago', $transaction], false),
            'response_payload' => $body,
        ]);

        return $transaction->fresh();
    }

    /** @param array<string, mixed> $data */
    private function payload(array $data, ?PaymentGateway $gateway = null): array
    {
        $method = (string) $data['method'];
        $payload = [
            'transaction_amount' => (float) $data['amount'],
            'description' => (string) ($data['description'] ?? 'Reserva Role Carioca Viagens'),
            'payment_method_id' => $this->paymentMethodId($method, (string) ($data['payment_method_id'] ?? '')),
            'installments' => (int) ($data['installments'] ?? 1),
            'external_reference' => (string) ($data['external_reference'] ?? 'RCV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5))),
            'statement_descriptor' => (string) ($gateway?->setting('statement_descriptor') ?: config('services.mercadopago.statement_descriptor')),
            'notification_url' => $gateway?->setting('notification_url') ?: config('services.mercadopago.notification_url') ?: route('webhooks.dynamic', $gateway?->code ?? 'mercadopago'),
            'payer' => [
                'email' => (string) ($data['payer_email'] ?? 'cliente@example.com'),
                'first_name' => (string) ($data['payer_name'] ?? 'Cliente'),
                'identification' => [
                    'type' => (string) ($data['payer_document_type'] ?? 'CPF'),
                    'number' => preg_replace('/\D/', '', (string) ($data['payer_document'] ?? '')),
                ],
            ],
            'additional_info' => [
                'items' => [
                    [
                        'id' => (string) ($data['item_id'] ?? 'viagem'),
                        'title' => (string) ($data['description'] ?? 'Reserva Role Carioca Viagens'),
                        'description' => 'Produto turistico',
                        'category_id' => 'travel',
                        'quantity' => 1,
                        'unit_price' => (float) $data['amount'],
                    ],
                ],
            ],
        ];

        if ($method === 'cartao') {
            $payload['token'] = (string) ($data['card_token'] ?? '');
            $payload['issuer_id'] = $data['issuer_id'] ?? null;
        }

        return array_filter($payload, fn ($value) => $value !== null && $value !== '');
    }

    private function paymentMethodId(string $method, string $override): string
    {
        if ($override !== '') {
            return $override;
        }

        return match ($method) {
            'pix' => 'pix',
            'boleto' => 'bolbradesco',
            default => 'visa',
        };
    }
}
