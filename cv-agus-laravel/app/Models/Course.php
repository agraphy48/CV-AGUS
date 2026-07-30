<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'code',
        'title',
        'english_title',
        'semester',
        'sks',
        'category',
        'program',
        'description',
        'prerequisites',
        'learning_outcomes',
        'syllabus',
        'recommended_textbooks',
        'materials_url',
        'icon_name',
    ];

    protected $casts = [
        'semester' => 'integer',
        'sks' => 'integer',
        'learning_outcomes' => 'array',
        'syllabus' => 'array',
        'recommended_textbooks' => 'array',
    ];
}
