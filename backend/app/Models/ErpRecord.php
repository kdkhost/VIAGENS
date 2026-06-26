<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ErpRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'erp_module_id',
        'module_slug',
        'code',
        'title',
        'status',
        'amount',
        'starts_on',
        'ends_on',
        'data',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'amount' => 'decimal:2',
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(ErpModule::class, 'erp_module_id');
    }
}
