<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ClearsPortfolioCache;

class Publication extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'title',
        'authors',
        'year',
        'journal_or_conference',
        'publisher',
        'type',
        'indexation',
        'doi',
        'url',
        'citation_count',
        'abstract',
        'keywords',
        'pdf_url',
        'bibtex',
    ];

    protected $casts = [
        'year' => 'integer',
        'citation_count' => 'integer',
        'authors' => 'array',
        'keywords' => 'array',
    ];
}
