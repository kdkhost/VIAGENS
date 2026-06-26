<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationWebhookLog extends Model
{
    protected $fillable = ['provider', 'event_type', 'external_id', 'status', 'headers', 'payload', 'processed_at'];

    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
