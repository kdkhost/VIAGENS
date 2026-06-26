<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $fillable = ['user_id', 'email', 'ip_address', 'user_agent', 'successful', 'reason'];

    protected function casts(): array
    {
        return ['successful' => 'boolean'];
    }
}
