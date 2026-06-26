<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GatewayWebhookRule extends Model
{
    protected $fillable = [
        'payment_gateway_id',
        'provider',
        'event_type',
        'reference_field',
        'status_field',
        'status_mapping',
        'success_status',
        'action',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'status_mapping' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
