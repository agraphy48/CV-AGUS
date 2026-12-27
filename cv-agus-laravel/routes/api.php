<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Dual rate limiting: per email+IP (5/min) AND per IP global (20/min) to stop brute force & password spraying
    $limiter = app(RateLimiter::class);
    $ip = (string) $request->ip();
    $key = 'login:' . mb_strtolower($request->email) . '|' . $ip;
    $ipKey = 'login-ip:' . $ip;
    if ($limiter->tooManyAttempts($key, 5) || $limiter->tooManyAttempts($ipKey, 20)) {
        $seconds = max($limiter->availableIn($key), $limiter->availableIn($ipKey));
        return response()->json([
            'success' => false,
            'message' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
        ], 429);
    }

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        $limiter->hit($key, 60);
        $limiter->hit($ipKey, 60);
        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }

    $limiter->clear($key);

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'token' => $token,
        'user' => [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ],
    ]);
});

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['success' => true]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'user' => [
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'role' => $request->user()->role,
        ],
    ]);
});

// Portfolio API for frontend
use App\Models\Profile;
use App\Models\Course;
use App\Models\Publication;
use App\Models\BookHki;
use App\Models\PkmProject;
use App\Models\Certification;
use App\Models\Award;
use App\Models\Organization;
use App\Models\WorkExperience;
use App\Models\Project;

// decodeJson() and resolveImageUrl() live in app/helpers.php (autoloaded via
// composer's "files" so they're still defined when routes are served from
// the route cache, which skips executing this file).

Route::get('/portfolio', function () {
    $profile = Profile::first();
    if (!$profile) {
        return response()->json(['error' => 'No data'], 404);
    }

    // Auto-sync Google Scholar publications at most once every 6 hours.
    $lastSyncKey = 'scholar_last_sync';
    if (!Cache::has($lastSyncKey)) {
        try {
            $service = app(\App\Services\GoogleScholarService::class);
            $publications = $service->fetchPublications();
            if (count($publications) > 0) {
                $service->sync($publications);
            }
            Cache::put($lastSyncKey, now()->timestamp, now()->addHours(6));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Auto Google Scholar sync failed: ' . $e->getMessage());
        }
    }

    // The rest of this payload (~10 full-table queries) is identical for every visitor and only
    // changes when an admin edits something in Filament. Cache it; every model behind these
    // queries uses the ClearsPortfolioCache trait to invalidate this key on save/delete, so the
    // short TTL here is just a safety net (e.g. for the Google Scholar auto-sync above, or mass
    // deletes that bypass model events), not the only invalidation path.
    return response()->json(Cache::remember('api_portfolio_response', now()->addMinutes(10), fn () => [
        'profile' => [
            'name' => $profile->name,
            'frontDegree' => $profile->front_degree,
            'degree' => $profile->degree,
            'title' => $profile->title,
            'institution' => $profile->institution,
            'department' => $profile->department,
            'studyProgram' => $profile->study_program,
            'nidn' => $profile->nidn,
            'nip' => $profile->nip,
            'functionalRank' => $profile->functional_rank,
            'kumPoints' => (int) $profile->kum_points,
            'employmentStatus' => $profile->employment_status,
            'email' => $profile->email,
            'bio' => $profile->bio,
            'avatarUrl' => $profile->avatar_url,
            'heroImageUrl' => $profile->hero_image_url,
            'statusBadge' => $profile->status_badge,
            'academicYear' => $profile->academic_year,
            'officeLocation' => $profile->office_location,
            'scholarStats' => [
                'citations' => (int) $profile->citations,
                'hIndex' => (int) $profile->h_index,
                'i10Index' => (int) $profile->i10_index,
                'sintaScore3Yr' => (float) $profile->sinta_score_3yr,
                'sintaScoreOverall' => (float) $profile->sinta_score_overall,
            ],
            'profiles' => [
                'googleScholar' => $profile->google_scholar,
                'sinta' => $profile->sinta,
                'scopus' => $profile->scopus,
                'orcid' => $profile->orcid,
                'researchGate' => $profile->research_gate,
            ],
        ],
        'courses' => Course::orderBy('semester')->get()->map(fn($c) => [
            'id' => (string) $c->id,
            'code' => $c->code,
            'title' => $c->title,
            'englishTitle' => $c->english_title,
            'semester' => (int) $c->semester,
            'sks' => (int) $c->sks,
            'category' => $c->category,
            'program' => $c->program,
            'description' => $c->description,
            'prerequisites' => $c->prerequisites,
            'learningOutcomes' => decodeJson($c->learning_outcomes),
            'syllabus' => decodeJson($c->syllabus),
            'recommendedTextbooks' => decodeJson($c->recommended_textbooks),
            'iconName' => $c->icon_name,
        ]),
        'publications' => Publication::orderBy('year', 'desc')->get()->map(fn($p) => [
            'id' => (string) $p->id,
            'title' => $p->title,
            'authors' => decodeJson($p->authors),
            'year' => (int) $p->year,
            'journalOrConference' => $p->journal_or_conference,
            'publisher' => $p->publisher,
            'type' => $p->type,
            'indexation' => $p->indexation,
            'doi' => $p->doi,
            'url' => $p->url,
            'citationCount' => (int) $p->citation_count,
            'abstract' => $p->abstract,
            'keywords' => decodeJson($p->keywords),
        ]),
        'booksAndHKI' => BookHki::orderBy('year', 'desc')->get()->map(fn($b) => [
            'id' => (string) $b->id,
            'type' => $b->type,
            'title' => $b->title,
            'year' => (int) $b->year,
            'registrationNumber' => $b->registration_number,
            'publisherOrAgency' => $b->publisher_or_agency,
            'description' => $b->description,
        ]),
        'pkmProjects' => PkmProject::orderBy('year', 'desc')->get()->map(fn($p) => [
            'id' => (string) $p->id,
            'title' => $p->title,
            'year' => (int) $p->year,
            'location' => $p->location,
            'targetCommunity' => $p->target_community,
            'partner' => $p->partner,
            'description' => $p->description,
            'outcomes' => decodeJson($p->outcomes),
            'imageUrl' => resolveImageUrl($p->image_url),
            'fundingSource' => $p->funding_source,
        ]),
        'certifications' => Certification::orderBy('year', 'desc')->get()->map(fn($c) => [
            'id' => (string) $c->id,
            'title' => $c->title,
            'issuer' => $c->issuer,
            'year' => (int) $c->year,
            'validUntil' => $c->valid_until,
            'certificateNo' => $c->certificate_no,
            'type' => $c->type,
            'icon' => $c->icon,
        ]),
        'awards' => Award::orderBy('year', 'desc')->get()->map(fn($a) => [
            'id' => (string) $a->id,
            'title' => $a->title,
            'event' => $a->event,
            'issuer' => $a->issuer,
            'year' => (int) $a->year,
            'category' => $a->category,
        ]),
        'organizations' => Organization::all()->map(fn($o) => [
            'id' => (string) $o->id,
            'role' => $o->role,
            'organizationName' => $o->organization_name,
            'period' => $o->period,
            'level' => $o->level,
        ]),
        'workExperiences' => WorkExperience::orderBy('start_date', 'desc')->get()->map(fn($w) => [
            'id' => (string) $w->id,
            'position' => $w->position,
            'company' => $w->company,
            'location' => $w->location,
            'startDate' => $w->start_date,
            'endDate' => $w->end_date,
            'isCurrent' => (bool) $w->is_current,
            'type' => $w->type,
            'description' => $w->description,
            'achievements' => decodeJson($w->achievements),
            'icon' => $w->icon,
        ]),
        'projects' => Project::orderBy('sort_order')->orderBy('year', 'desc')->get()->map(fn($p) => [
            'id' => (string) $p->id,
            'title' => $p->title,
            'client' => $p->client,
            'year' => $p->year,
            'category' => $p->category,
            'status' => $p->status,
            'description' => $p->description,
            'techStack' => decodeJson($p->tech_stack),
            'imageUrl' => resolveImageUrl($p->image_url),
            'link' => $p->link,
        ]),
    ]));
});

// Authenticated sync endpoints for professional portfolio data
Route::middleware(['auth:sanctum', 'can:is-admin'])->prefix('sync')->group(function () {
    Route::post('/work-experiences', function (Request $request) {
        $items = $request->input('items', []);
        if (!is_array($items)) {
            return response()->json(['error' => 'Invalid payload'], 422);
        }

        WorkExperience::query()->delete();

        foreach ($items as $item) {
            if (!is_array($item) || empty($item['position'])) {
                continue;
            }
            WorkExperience::create([
                'position' => $item['position'],
                'company' => $item['company'] ?? '',
                'location' => $item['location'] ?? null,
                'start_date' => $item['startDate'] ?? null,
                'end_date' => $item['isCurrent'] ? 'Sekarang' : ($item['endDate'] ?? null),
                'is_current' => (bool) ($item['isCurrent'] ?? false),
                'type' => $item['type'] ?? null,
                'description' => $item['description'] ?? null,
                'achievements' => $item['achievements'] ?? [],
                'icon' => $item['icon'] ?? null,
            ]);
        }

        // Query-builder mass delete above doesn't fire model events, so force an invalidation
        // here in case $items was empty (no create() call to trigger the trait's own clearing).
        Cache::forget('api_portfolio_response');

        return response()->json(['success' => true, 'count' => count($items)]);
    });

    Route::post('/projects', function (Request $request) {
        $items = $request->input('items', []);
        if (!is_array($items)) {
            return response()->json(['error' => 'Invalid payload'], 422);
        }

        Project::query()->delete();

        foreach ($items as $index => $item) {
            if (!is_array($item) || empty($item['title'])) {
                continue;
            }
            Project::create([
                'title' => $item['title'],
                'client' => $item['client'] ?? null,
                'year' => $item['year'] ?? null,
                'category' => $item['category'] ?? null,
                'status' => $item['status'] ?? 'Selesai',
                'description' => $item['description'] ?? null,
                'tech_stack' => $item['techStack'] ?? [],
                'link' => $item['link'] ?? null,
                'sort_order' => $index + 1,
            ]);
        }

        // See the same comment in /sync/work-experiences above.
        Cache::forget('api_portfolio_response');

        return response()->json(['success' => true, 'count' => count($items)]);
    });
});

// ============================================================
// Public Contact API (rate-limited + honeypot anti-spam)
// ============================================================
Route::post('/contact', [HomeController::class, 'contact'])->middleware('throttle:contact');

// ============================================================
// News Portal (public)
// ============================================================
Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index']);
    Route::get('/{slug}', [NewsController::class, 'show']);
    Route::post('/{slug}/comments', [NewsController::class, 'comment'])->middleware('throttle:comments');
    Route::post('/ad-track/{id}', [NewsController::class, 'adTrack'])->middleware('throttle:ad-track');
});