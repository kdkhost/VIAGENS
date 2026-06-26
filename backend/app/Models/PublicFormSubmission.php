<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicFormSubmission extends Model
{
    protected $fillable = [
        'form_type',
        'protocol',
        'name',
        'email',
        'whatsapp',
        'subject',
        'destination',
        'preferred_date',
        'status',
        'payload',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'payload' => 'array',
        ];
    }
}
