<?php

namespace App\Console\Commands\Ai;

use App\Models\AiGenerationLog;
use App\Models\AiGenerationSchedule;
use App\Models\AiRoleConfig;
use App\Models\NewsArticle;
use App\Services\Ai\ArticleGenerationPipeline;
use Illuminate\Console\Command;

/**
 * Drives every admin-configured clock-time schedule ("Jadwal Pembuatan Otomatis" and "Jadwal Publish
 * Otomatis"). Meant to run every minute via the Laravel scheduler (see routes/console.php) - since
 * these are DB-configured times rather than fixed cron expressions, this command itself checks
 * whether "now" matches any configured slot and only acts on it once per slot.
 */
class RunAiScheduler extends Command
{
    protected $signature = 'ai:schedule:run';

    protected $description = 'Check AI Generator schedules (creation + publish) and run whatever matches the current minute';

    public function handle(ArticleGenerationPipeline $pipeline): int
    {
        $now = now();
        $nowKey = $now->format('Y-m-d H:i');
        $nowHhMm = $now->format('H:i');

        $this->runCreationSchedules($pipeline, $nowKey, $nowHhMm);
        $this->runPublishSchedules($nowKey, $nowHhMm);

        return self::SUCCESS;
    }

    protected function runCreationSchedules(ArticleGenerationPipeline $pipeline, string $nowKey, string $nowHhMm): void
    {
        $schedules = AiGenerationSchedule::query()->creation()->active()->get()
            ->filter(fn (AiGenerationSchedule $s) => $s->timeHhMm() === $nowHhMm && $s->last_run_key !== $nowKey);

        if ($schedules->isEmpty()) {
            return;
        }

        $writer = AiRoleConfig::writer();

        foreach ($schedules as $schedule) {
            $schedule->update(['last_run_key' => $nowKey, 'last_run_at' => now()]);

            if (! $writer->isUsable()) {
                // Skip silently per spec - just log it, no output/notification expected here.
                AiGenerationLog::write('error', 'failed', "Jadwal pembuatan #{$schedule->id} dilewati: AI Writer belum aktif/provider belum diatur.", role: 'writer');

                continue;
            }

            $summary = $pipeline->run($schedule->category_id, (int) ($schedule->max_articles ?: 7), $schedule->mode);

            $this->info("Jadwal creation #{$schedule->id} ({$nowHhMm}): dibuat={$summary['created']} diterbitkan={$summary['published']} dijadwalkan={$summary['scheduled']} review={$summary['review']} ditolak={$summary['rejected']} gagal={$summary['failed']}");
        }
    }

    protected function runPublishSchedules(string $nowKey, string $nowHhMm): void
    {
        $schedules = AiGenerationSchedule::query()->publish()->active()->get()
            ->filter(fn (AiGenerationSchedule $s) => $s->timeHhMm() === $nowHhMm && $s->last_run_key !== $nowKey);

        if ($schedules->isEmpty()) {
            return;
        }

        foreach ($schedules as $schedule) {
            $schedule->update(['last_run_key' => $nowKey, 'last_run_at' => now()]);
        }

        $due = NewsArticle::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_for')
            ->where('scheduled_for', '<=', now())
            ->get();

        foreach ($due as $article) {
            $article->update(['status' => 'published', 'published_at' => $article->scheduled_for ?? now()]);
            AiGenerationLog::write('publish', 'success', 'Artikel ditayangkan sesuai Jadwal Publish Otomatis.', articleId: $article->id);
        }

        if ($due->isNotEmpty()) {
            $this->info("Jadwal publish ({$nowHhMm}): {$due->count()} artikel ditayangkan.");
        }
    }
}
