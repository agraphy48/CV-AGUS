<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class BookHki extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'type',
        'title',
        'year',
        'registration_number',
        'publisher_or_agency',
        'description',
        'link',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
}
