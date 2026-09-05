<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class Project extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'title',
        'client',
        'year',
        'category',
        'status',
        'description',
        'tech_stack',
        'image_url',
        'link',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'sort_order' => 'integer',
    ];
}
