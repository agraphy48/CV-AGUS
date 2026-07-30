<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        'role',
        'organization_name',
        'period',
        'level',
    ];
}
