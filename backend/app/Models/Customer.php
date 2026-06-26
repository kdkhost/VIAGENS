<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class Customer extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'avatar',
        'document',
        'email',
        'phone',
        'whatsapp',
        'passport',
        'birth_date',
        'zip_code',
        'address',
        'number',
        'district',
        'city',
        'state',
        'preferences',
        'preferred_theme',
        'status',
        'password',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'preferences' => 'array',
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function quoteRequests(): HasMany
    {
        return $this->hasMany(QuoteRequest::class);
    }
}
