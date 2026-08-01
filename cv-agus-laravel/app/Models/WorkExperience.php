<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    protected $fillable = [
        'position',
        'company',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'type',
        'description',
        'achievements',
        'icon',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'achievements' => 'array',
    ];
}
