<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'reservation_id',
        'customer_id',
        'finance_transaction_id',
        'payment_gateway_id',
        'gateway',
        'method',
        'status',
        'amount',
        'installments',
        'gateway_payment_id',
        'external_reference',
        'payer_email',
        'payer_document',
        'pix_qr_code',
        'pix_qr_code_base64',
        'ticket_url',
        'checkout_url',
        'return_url',
        'paid_at',
        'expires_at',
        'request_payload',
        'response_payload',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'request_payload' => 'array',
            'response_payload' => 'array',
            'metadata' => 'array',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
