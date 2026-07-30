<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PkmProject extends Model
{
    protected $fillable = [
        'title',
        'year',
        'location',
        'target_community',
        'partner',
        'description',
        'outcomes',
        'image_url',
        'gallery_urls',
        'funding_source',
    ];

    protected $casts = [
        'year' => 'integer',
        'outcomes' => 'array',
        'gallery_urls' => 'array',
    ];
}
