<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalCronRun extends Model
{
    protected $fillable = [
        'internal_cron_task_id',
        'task_slug',
        'status',
        'started_at',
        'finished_at',
        'duration_ms',
        'output',
        'error',
        'context',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'duration_ms' => 'integer',
            'context' => 'array',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(InternalCronTask::class, 'internal_cron_task_id');
    }
}
