<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Concerns\ClearsPortfolioCache;

class Profile extends Model
{
    use ClearsPortfolioCache;

    protected $fillable = [
        'name',
        'front_degree',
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
        'google_scholar',
        'sinta',
        'scopus',
        'orcid',
        'research_gate',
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

    protected $appends = [
        'scholar_stats',
        'profiles',
    ];

    protected function scholarStats(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'citations' => $this->citations ?? 0,
                'h_index' => $this->h_index ?? 0,
                'i10_index' => $this->i10_index ?? 0,
                'sinta_score_3yr' => $this->sinta_score_3yr ?? 0,
                'sinta_score_overall' => $this->sinta_score_overall ?? 0,
            ],
        );
    }

    protected function profiles(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'google_scholar' => $this->google_scholar ?? '#',
                'sinta' => $this->sinta ?? '#',
                'scopus' => $this->scopus ?? '#',
                'orcid' => $this->orcid ?? '#',
                'research_gate' => $this->research_gate ?? '#',
            ],
        );
    }
}
