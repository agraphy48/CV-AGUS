<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookHki extends Model
{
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
