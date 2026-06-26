<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WafEvent extends Model
{
    protected $fillable = ['waf_rule_id', 'risk', 'ip_address', 'path', 'method', 'action', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }
}
