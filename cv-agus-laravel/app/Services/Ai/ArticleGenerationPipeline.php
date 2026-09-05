<?php

namespace App\Services\Ai;

use App\Models\AiGenerationLog;
use App\Models\AiGenerationSchedule;
use App\Models\AiRoleConfig;
use App\Models\AiSetting;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\RssSource;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Orchestrates the full AI Writer -> AI Editor -> publish pipeline. Used both by the manual
 * "Buat Artikel Sekarang" trigger and by the scheduled `ai:schedule:run` command.
 */
class ArticleGenerationPipeline
{
    public function __construct(
        protected RssFeedService $feeds = new RssFeedService(),
        protected ArticleWriterService $writerService = new ArticleWriterService(),
        protected ArticleEditorService $editorService = new ArticleEditorService(),
    ) {
    }

    /**
     * @param  string|null  $scheduleMode  'draft' | 'auto_publish' | null (null = manual trigger,
     *                                     no mode picker exists there - see class docblock below).
     * @return array{created: int, published: int, scheduled: int, review: int, rejected: int, failed: int, messages: list<string>}
     */
    public function run(?int $categoryId, int $limit, ?string $scheduleMode = null, ?int $triggeredByUserId = null): array
    {
        $summary = ['created' => 0, 'published' => 0, 'scheduled' => 0, 'review' => 0, 'rejected' => 0, 'failed' => 0, 'messages' => []];

        $writer = AiRoleConfig::writer();

        if (! $writer->isUsable()) {
            $summary['messages'][] = 'Provider AI belum diatur untuk AI Writer.';
            AiGenerationLog::write('error', 'failed', 'Percobaan generate dibatalkan: AI Writer belum aktif/provider belum diatur.', role: 'writer');

            return $summary;
        }

        $settings = AiSetting::current();
        $editor = AiRoleConfig::editor();

        $items = $this->collectItems($categoryId, $limit);

        if (empty($items)) {
            $summary['messages'][] = 'Tidak ada item RSS baru yang ditemukan dari sumber aktif.';

            return $summary;
        }

        foreach ($items as $entry) {
            /** @var RssSource $source */
            $source = $entry['source'];
            $item = $entry['item'];

            $categoryHint = $source->category?->name;

            $result = $this->writerService->write($writer, $settings, $item, $categoryHint);

            if (! $result['ok']) {
                $summary['failed']++;
                $summary['messages'][] = "Gagal menulis artikel dari \"{$item['title']}\": {$result['error']}";
                AiGenerationLog::write('creation', 'failed', $result['error'], providerProfileId: $writer->provider_profile_id, role: 'writer', context: ['source_item' => $item['title'], 'source_url' => $item['link']]);

                continue;
            }

            $article = $this->createArticleFromDraft($result['data'], $source, $item, $settings, $editor);
            $summary['created']++;

            AiGenerationLog::write('creation', 'success', "Artikel dibuat dari RSS: {$item['title']}", articleId: $article->id, providerProfileId: $writer->provider_profile_id, role: 'writer', context: ['usage' => $result['usage'] ?? null]);

            $this->reviewAndFinalize($article, $item, $editor, $scheduleMode, $summary);
        }

        return $summary;
    }

    /**
     * Manual trigger convenience wrapper: same as run() but with clearer messaging for the "Buat
     * Artikel Sekarang" tab, which has no Mode picker. See docblock on run() for the default used
     * when the AI Editor is inactive.
     */
    public function runManual(?int $categoryId, int $limit, int $triggeredByUserId): array
    {
        return $this->run($categoryId, $limit, scheduleMode: null, triggeredByUserId: $triggeredByUserId);
    }

    /**
     * @return list<array{source: RssSource, item: array}>
     */
    protected function collectItems(?int $categoryId, int $limit): array
    {
        $sourcesQuery = RssSource::query()->active();

        if ($categoryId) {
            $sourcesQuery->where('category_id', $categoryId);
        }

        $sources = $sourcesQuery->get();

        // If a category filter was given but no source is tagged with it, fall back to all active
        // sources so the request still produces results (the writer is told the category hint).
        if ($sources->isEmpty() && $categoryId) {
            $sources = RssSource::query()->active()->get();
        }

        $existingSourceUrls = NewsArticle::query()->whereNotNull('source_url')->pluck('source_url')->flip();

        $collected = [];

        foreach ($sources as $source) {
            if (count($collected) >= $limit) {
                break;
            }

            $items = $this->feeds->fetch($source->url);
            $source->update(['last_fetched_at' => now()]);

            foreach ($items as $item) {
                if (count($collected) >= $limit) {
                    break;
                }

                if (isset($existingSourceUrls[$item['link']])) {
                    continue; // already processed before, skip duplicate
                }

                $collected[] = ['source' => $source, 'item' => $item];
                $existingSourceUrls[$item['link']] = true;
            }
        }

        return $collected;
    }

    protected function createArticleFromDraft(array $draft, RssSource $source, array $item, AiSetting $settings, AiRoleConfig $editor): NewsArticle
    {
        $categoryId = $this->resolveCategoryId($draft['category_suggestion'] ?? null, $source->category_id);
        $authorId = $this->resolveAiAuthorId();

        // Initial status before editor review: if AI Editor isn't active at all, we still park it
        // as pending_review by default here - the caller (reviewAndFinalize) immediately overwrites
        // this based on the real schedule mode / editor verdict.
        $article = NewsArticle::create([
            'title' => Str::limit((string) ($draft['title'] ?? $item['title']), 250, ''),
            'excerpt' => $draft['excerpt'] ?? null,
            // AI Writer output is untrusted (its prompt embeds RSS feed text a malicious source
            // could poison) and goes straight to the public site via dangerouslySetInnerHTML -
            // sanitize before it ever touches the DB.
            'content' => HtmlSanitizer::sanitize($draft['content'] ?? '<p></p>'),
            'category_id' => $categoryId,
            'author_id' => $authorId,
            'status' => 'pending_review',
            'ai_generated' => true,
            'source_url' => $item['link'],
            'rss_source_id' => $source->id,
            'reference_list' => $draft['references'] ?? null,
            'meta_title' => $settings->seo_enabled ? ($draft['meta_title'] ?? null) : null,
            'meta_description' => $settings->seo_enabled ? ($draft['meta_description'] ?? null) : null,
            'focus_keyword' => $settings->seo_enabled ? ($draft['focus_keyword'] ?? null) : null,
        ]);

        return $article;
    }

    /**
     * Runs the AI Editor (if active) and decides the article's final state, mutating $summary.
     */
    protected function reviewAndFinalize(NewsArticle $article, array $sourceItem, AiRoleConfig $editor, ?string $scheduleMode, array &$summary): void
    {
        $settings = AiSetting::current();

        // AI Editor inactive (or AUTO KOREKSI off): the schedule's own Mode decides directly, since
        // no independent quality check can run. Manual trigger has no Mode picker, so it defaults
        // to pending_review (safe default - a human must confirm quality without an editor gate).
        if (! $settings->auto_koreksi || ! $editor->isUsable()) {
            $effectiveMode = $scheduleMode ?? 'draft';

            if ($effectiveMode === 'auto_publish') {
                $this->publishOrSchedule($article);
                $this->tallyFinalStatus($article, $summary);
            } else {
                $article->update(['status' => 'pending_review']);
                $summary['review']++;
            }

            return;
        }

        $result = $this->editorService->review($editor, $article, $sourceItem['summary']);

        if (! $result['ok']) {
            // Editor call failed (down provider, bad response, etc.) - fail safe to pending_review
            // rather than silently publishing or losing the draft.
            $article->update(['status' => 'pending_review', 'ai_notes' => 'AI Editor gagal diproses: ' . $result['error']]);
            $summary['review']++;
            $summary['messages'][] = "AI Editor gagal untuk artikel #{$article->id}: {$result['error']}";
            AiGenerationLog::write('review', 'failed', $result['error'], articleId: $article->id, providerProfileId: $editor->provider_profile_id, role: 'editor');

            return;
        }

        $data = $result['data'];
        $verdict = $data['verdict'] ?? 'review';

        $updates = [
            'ai_notes' => $data['meta_notes'] ?? null,
            'visual_suggestions' => $data['visual_suggestions'] ?? null,
        ];

        if (! empty($data['edited_title'])) {
            $updates['title'] = Str::limit((string) $data['edited_title'], 250, '');
        }
        if (! empty($data['edited_content'])) {
            // Same untrusted-output concern as the writer draft above.
            $updates['content'] = HtmlSanitizer::sanitize($data['edited_content']);
        }

        AiGenerationLog::write('review', 'success', "Verdict AI Editor: {$verdict}", articleId: $article->id, providerProfileId: $editor->provider_profile_id, role: 'editor', context: ['usage' => $result['usage'] ?? null]);

        if ($verdict === 'reject') {
            $updates['status'] = 'rejected';
            $updates['ai_notes'] = $data['rejection_reason'] ?? ($updates['ai_notes'] ?? 'Ditolak oleh AI Editor.');
            $article->update($updates);
            $summary['rejected']++;
            AiGenerationLog::write('publish', 'success', 'Artikel ditolak otomatis oleh AI Editor (etika/legalitas).', articleId: $article->id, role: 'editor', context: ['reason' => $updates['ai_notes']]);

            return;
        }

        if ($verdict === 'review') {
            $updates['status'] = 'pending_review';
            $article->update($updates);
            $summary['review']++;

            return;
        }

        // verdict === 'publish': the schedule's Mode still governs whether a clean pass actually
        // goes live automatically. Draft mode = still needs manual review despite a clean pass.
        // Manual trigger (scheduleMode === null) is treated as auto_publish, since clicking
        // "Buat Artikel Sekarang" implies wanting the normal automatic result, not an extra gate.
        $article->update($updates);
        $effectiveMode = $scheduleMode ?? 'auto_publish';

        if ($effectiveMode === 'draft') {
            $article->update(['status' => 'pending_review']);
            $summary['review']++;

            return;
        }

        $this->publishOrSchedule($article->fresh());
        $this->tallyFinalStatus($article->fresh(), $summary);
    }

    /**
     * "Jadwal Publish Otomatis": if any publish-schedule rows exist, queue the article (status =
     * scheduled, scheduled_for = next matching slot) instead of publishing immediately. If the list
     * is empty, publish right away - matching the spec's "publish immediately as today" fallback.
     */
    public function publishOrSchedule(NewsArticle $article): void
    {
        $nextSlot = $this->nextPublishSlot();

        if ($nextSlot === null) {
            $article->update(['status' => 'published', 'published_at' => now()]);
            AiGenerationLog::write('publish', 'success', 'Artikel diterbitkan otomatis (tidak ada Jadwal Publish Otomatis, langsung tayang).', articleId: $article->id);

            return;
        }

        $article->update(['status' => 'scheduled', 'scheduled_for' => $nextSlot]);
        AiGenerationLog::write('publish', 'success', "Artikel dijadwalkan untuk tayang pada {$nextSlot->format('Y-m-d H:i')} sesuai Jadwal Publish Otomatis.", articleId: $article->id);
    }

    public function nextPublishSlot(): ?Carbon
    {
        $slots = AiGenerationSchedule::query()->publish()->active()->pluck('time');

        if ($slots->isEmpty()) {
            return null;
        }

        $now = now();
        $todayCandidates = [];

        foreach ($slots as $time) {
            [$h, $m] = array_map('intval', explode(':', (string) $time));
            $candidate = $now->copy()->setTime($h, $m, 0);
            $todayCandidates[] = $candidate;
        }

        sort($todayCandidates);

        foreach ($todayCandidates as $candidate) {
            if ($candidate->greaterThan($now)) {
                return $candidate;
            }
        }

        // No slot left today - use the earliest slot tomorrow.
        return $todayCandidates[0]->addDay();
    }

    protected function tallyFinalStatus(NewsArticle $article, array &$summary): void
    {
        if ($article->status === 'published') {
            $summary['published']++;
        } elseif ($article->status === 'scheduled') {
            $summary['scheduled']++;
        }
    }

    protected function resolveCategoryId(?string $suggestedName, ?int $fallbackCategoryId): ?int
    {
        if ($suggestedName) {
            $match = NewsCategory::query()->where('name', 'like', trim($suggestedName))->first();
            if ($match) {
                return $match->id;
            }
        }

        return $fallbackCategoryId;
    }

    protected function resolveAiAuthorId(): int
    {
        $admin = User::query()->where('role', 'admin')->orderBy('id')->first();

        return $admin?->id ?? (User::query()->orderBy('id')->first()?->id ?? 1);
    }
}
