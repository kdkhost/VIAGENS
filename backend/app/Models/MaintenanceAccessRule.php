<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAccessRule extends Model
{
    protected $fillable = ['type', 'value', 'label', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
