<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'degree',
        'title',
        'institution',
        'department',
        'study_program',
        'nidn',
        'nip',
        'functional_rank',
        'kum_points',
        'employment_status',
        'email',
        'office_location',
        'bio',
        'citations',
        'h_index',
        'i10_index',
        'sinta_score_3yr',
        'sinta_score_overall',
        'google_scholar_url',
        'sinta_url',
        'scopus_url',
        'orcid_url',
        'researchgate_url',
        'avatar_url',
        'hero_image_url',
        'status_badge',
        'academic_year',
    ];

    protected $casts = [
        'kum_points' => 'integer',
        'citations' => 'integer',
        'h_index' => 'integer',
        'i10_index' => 'integer',
        'sinta_score_3yr' => 'float',
        'sinta_score_overall' => 'float',
    ];
}
