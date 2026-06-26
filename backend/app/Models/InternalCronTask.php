<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternalCronTask extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'command',
        'parameters',
        'frequency_minutes',
        'timeout_seconds',
        'without_overlap',
        'is_active',
        'status',
        'next_run_at',
        'last_run_at',
        'last_success_at',
    ];

    protected function casts(): array
    {
        return [
            'parameters' => 'array',
            'frequency_minutes' => 'integer',
            'timeout_seconds' => 'integer',
            'without_overlap' => 'boolean',
            'is_active' => 'boolean',
            'next_run_at' => 'datetime',
            'last_run_at' => 'datetime',
            'last_success_at' => 'datetime',
        ];
    }

    public function runs(): HasMany
    {
        return $this->hasMany(InternalCronRun::class);
    }
}
