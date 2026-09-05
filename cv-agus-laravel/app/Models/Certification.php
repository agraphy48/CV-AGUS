<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class Certification extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'title',
        'issuer',
        'year',
        'valid_until',
        'certificate_no',
        'type',
        'icon',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
}
