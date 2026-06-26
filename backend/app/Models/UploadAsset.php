<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadAsset extends Model
{
    protected $fillable = [
        'disk',
        'original_name',
        'stored_name',
        'path',
        'mime_type',
        'size',
        'width',
        'height',
        'extension',
        'converted_path',
        'created_by',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }
}
