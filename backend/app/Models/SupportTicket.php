<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'protocol',
        'customer_id',
        'subject',
        'priority',
        'status',
        'description',
        'assigned_to',
    ];
}
