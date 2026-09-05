<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class Organization extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'role',
        'organization_name',
        'period',
        'level',
    ];
}
