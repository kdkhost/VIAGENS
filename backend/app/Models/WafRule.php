<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WafRule extends Model
{
    protected $fillable = ['name', 'type', 'pattern', 'action', 'is_active', 'score'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
