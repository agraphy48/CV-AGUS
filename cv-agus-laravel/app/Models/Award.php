<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class Award extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'title',
        'event',
        'issuer',
        'year',
        'category',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
}
