<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangelogEntry extends Model
{
    protected $fillable = ['version', 'category', 'title', 'description', 'created_by'];
}
