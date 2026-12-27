<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\NewsComment;
use App\Models\AdBanner;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * List published articles with optional category filter & search.
     */
    public function index(Request $request)
    {
        $query = NewsArticle::published()
            ->with(['category', 'author:id,name'])
            ->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $safeSearch = addcslashes(mb_substr(trim((string) $request->search), 0, 100), '%_\\');
            $query->where(function ($q) use ($safeSearch) {
                $q->where('title', 'like', "%{$safeSearch}%")
                    ->orWhere('excerpt', 'like', "%{$safeSearch}%");
            });
        }

        $perPage = min(max($request->integer('per_page', 9), 1), 50);
        $articles = $query->paginate($perPage);

        return response()->json([
            'articles' => $articles->map(fn (NewsArticle $a) => $this->summarize($a)),
            'meta' => [
                'total' => $articles->total(),
                'per_page' => $articles->perPage(),
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
            ],
            'categories' => NewsCategory::orderBy('name')->get(['id', 'name', 'slug', 'color']),
        ]);
    }

    /**
     * Show a single published article by slug, incrementing pageviews.
     */
    public function show(Request $request, string $slug)
    {
        $article = NewsArticle::published()
            ->with(['category', 'author:id,name', 'approvedComments.user:id,name'])
            ->where('slug', $slug)
            ->first();

        if (! $article) {
            return response()->json(['message' => 'Artikel tidak ditemukan.'], 404);
        }

        $article->increment('pageviews');

        return response()->json([
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt,
                'content' => HtmlSanitizer::sanitize($article->content),
                'featured_image' => $article->featured_image,
                'video_url' => $article->video_url,
                'category' => $article->category ? ['id' => $article->category->id, 'name' => $article->category->name, 'slug' => $article->category->slug, 'color' => $article->category->color] : null,
                'author' => $article->author ? $article->author->name : null,
                'published_at' => $article->published_at?->toIso8601String(),
                'pageviews' => $article->pageviews,
                'meta_title' => $article->meta_title,
                'meta_description' => $article->meta_description,
                'comments' => $article->approvedComments->map(fn (NewsComment $c) => [
                    'id' => $c->id,
                    'name' => $c->user?->name ?? $c->guest_name ?? 'Anonim',
                    'body' => $c->body,
                    'created_at' => $c->created_at?->toIso8601String(),
                ]),
            ],
            'related' => NewsArticle::published()
                ->where('id', '!=', $article->id)
                ->where('category_id', $article->category_id)
                ->latest('published_at')
                ->limit(3)
                ->get()
                ->map(fn (NewsArticle $a) => $this->summarize($a)),
            'ad_banners' => AdBanner::active()->where('position', 'sidebar')->get(['title', 'image_url', 'link_url', 'html'])->map(fn (AdBanner $ad) => [
                'title' => $ad->title,
                'image_url' => $ad->image_url,
                'link_url' => $ad->link_url,
                'html' => $ad->html ? HtmlSanitizer::sanitize($ad->html) : null,
            ]),
        ]);
    }

    /**
     * Store a comment on an article (guest or authenticated user).
     */
    public function comment(Request $request, string $slug)
    {
        $article = NewsArticle::published()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'body' => 'required|string|max:1000',
            'name' => 'nullable|string|max:100',
        ]);

        $comment = NewsComment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()?->id,
            'guest_name' => $request->user() ? null : (trim(strip_tags((string) ($validated['name'] ?? ''))) ?: 'Anonim'),
            'body' => trim(strip_tags($validated['body'])),
            'is_approved' => true,
        ]);

        return response()->json([
            'comment' => [
                'id' => $comment->id,
                'name' => $comment->user?->name ?? $comment->guest_name ?? 'Anonim',
                'body' => $comment->body,
                'created_at' => $comment->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * Track an ad impression/click.
     */
    public function adTrack(Request $request, int $id)
    {
        $banner = AdBanner::find($id);
        if ($banner) {
            $column = $request->input('type') === 'click' ? 'clicks' : 'impressions';
            $banner->increment($column);
        }

        return response()->json(['success' => true]);
    }

    protected function summarize(NewsArticle $a): array
    {
        return [
            'id' => $a->id,
            'title' => $a->title,
            'slug' => $a->slug,
            'excerpt' => $a->excerpt,
            'featured_image' => $a->featured_image,
            'category' => $a->category ? ['id' => $a->category->id, 'name' => $a->category->name, 'slug' => $a->category->slug, 'color' => $a->category->color] : null,
            'author' => $a->author?->name,
            'published_at' => $a->published_at?->toIso8601String(),
            'pageviews' => $a->pageviews,
        ];
    }
}
