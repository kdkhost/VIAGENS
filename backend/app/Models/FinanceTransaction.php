<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'description',
        'amount',
        'due_date',
        'paid_at',
        'payment_method',
        'cost_center',
        'status',
        'gateway',
        'gateway_reference',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'date',
            'metadata' => 'array',
        ];
    }
}
