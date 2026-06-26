<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SystemNotification extends Model
{
    protected $fillable = ['notifiable_type', 'notifiable_id', 'category', 'title', 'message', 'url', 'read_at', 'metadata'];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->normalizeLocalUrl($value),
            set: fn (?string $value) => $this->normalizeLocalUrl($value),
        );
    }

    private function normalizeLocalUrl(?string $value): ?string
    {
        if (! $value) {
            return $value;
        }

        $parts = parse_url($value);
        $host = $parts['host'] ?? null;

        if (! $host || ! in_array($host, ['127.0.0.1', 'localhost', request()->getHost()], true)) {
            return $value;
        }

        return ($parts['path'] ?? '/')
            .(isset($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
