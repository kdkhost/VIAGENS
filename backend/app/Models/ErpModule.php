<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErpModule extends Model
{
    protected $fillable = ['slug', 'name', 'group', 'icon', 'fields', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function records(): HasMany
    {
        return $this->hasMany(ErpRecord::class);
    }
}
