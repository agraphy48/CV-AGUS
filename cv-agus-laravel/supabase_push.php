<?php

/*
 * Push data from the local database to Supabase via REST API.
 *
 * Usage:
 *   php supabase_push.php <SUPABASE_URL> <SUPABASE_SERVICE_KEY>
 *
 * Example:
 *   php supabase_push.php https://abcdefgh.supabase.co eyJhbGciOi...
 */

if ($argc < 3) {
    fwrite(STDERR, "Usage: php supabase_push.php <SUPABASE_URL> <SERVICE_ROLE_KEY>\n");
    exit(1);
}

$supabaseUrl = rtrim($argv[1], '/');
$apiKey = $argv[2];

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Map: Supabase table name => Eloquent model with fields to push.
// This mirrors the migrations so columns exist on the Supabase side.
$tables = [
    'profiles' => [
        'model' => \App\Models\Profile::class,
        'fields' => ['name', 'degree', 'title', 'institution', 'department', 'study_program', 'nidn', 'nip', 'functional_rank', 'kum_points', 'employment_status', 'email', 'office_location', 'bio', 'avatar_url', 'hero_image_url', 'status_badge', 'academic_year', 'citations', 'h_index', 'i10_index', 'sinta_score_3yr', 'sinta_score_overall', 'google_scholar', 'sinta', 'scopus', 'orcid', 'research_gate'],
    ],
    'courses' => [
        'model' => \App\Models\Course::class,
        'fields' => ['code', 'title', 'english_title', 'semester', 'sks', 'category', 'program', 'description', 'prerequisites', 'learning_outcomes', 'syllabus', 'recommended_textbooks', 'materials_url', 'icon_name'],
    ],
    'publications' => [
        'model' => \App\Models\Publication::class,
        'fields' => ['title', 'authors', 'year', 'journal_or_conference', 'publisher', 'type', 'indexation', 'doi', 'url', 'citation_count', 'abstract', 'keywords', 'pdf_url', 'bibtex'],
    ],
    'book_hkis' => [
        'model' => \App\Models\BookHki::class,
        'fields' => ['type', 'title', 'year', 'registration_number', 'publisher_or_agency', 'description', 'link'],
    ],
    'pkm_projects' => [
        'model' => \App\Models\PkmProject::class,
        'fields' => ['title', 'year', 'location', 'target_community', 'partner', 'description', 'outcomes', 'image_url', 'gallery_urls', 'funding_source'],
    ],
    'certifications' => [
        'model' => \App\Models\Certification::class,
        'fields' => ['title', 'issuer', 'year', 'valid_until', 'certificate_no', 'type', 'icon'],
    ],
    'awards' => [
        'model' => \App\Models\Award::class,
        'fields' => ['title', 'event', 'issuer', 'year', 'category'],
    ],
    'organizations' => [
        'model' => \App\Models\Organization::class,
        'fields' => ['role', 'organization_name', 'period', 'level'],
    ],
    'work_experiences' => [
        'model' => \App\Models\WorkExperience::class,
        'fields' => ['position', 'company', 'location', 'start_date', 'end_date', 'is_current', 'type', 'description', 'achievements', 'icon'],
    ],
    'projects' => [
        'model' => \App\Models\Project::class,
        'fields' => ['title', 'client', 'year', 'category', 'status', 'description', 'tech_stack', 'image_url', 'link', 'sort_order'],
    ],
];

$client = new \GuzzleHttp\Client([
    'base_uri' => $supabaseUrl,
    'timeout' => 30,
    'headers' => [
        'apikey' => $apiKey,
        'Authorization' => 'Bearer ' . $apiKey,
        'Content-Type' => 'application/json',
        'Prefer' => 'return=minimal',
    ],
]);

$totalPushed = 0;
$totalErrors = 0;

foreach ($tables as $table => $cfg) {
    $records = $cfg['model']::all();
    $count = 0;

    foreach ($records as $record) {
        $payload = [];
        foreach ($cfg['fields'] as $field) {
            $payload[$field] = $record->{$field};
        }

        try {
            $client->post("/rest/v1/{$table}", ['json' => $payload]);
            $count++;
            $totalPushed++;
        } catch (\Throwable $e) {
            $totalErrors++;
            fwrite(STDERR, "[{$table}] ERROR: " . $e->getMessage() . "\n");
        }
    }

    echo "{$table}: pushed {$count}/{$records->count()}\n";
}

echo "\nDone. Total pushed: {$totalPushed}, errors: {$totalErrors}\n";

exit($totalErrors > 0 ? 1 : 0);
