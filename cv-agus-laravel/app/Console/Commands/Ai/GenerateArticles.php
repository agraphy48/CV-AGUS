<?php

namespace App\Console\Commands\Ai;

use App\Services\Ai\ArticleGenerationPipeline;
use Illuminate\Console\Command;

class GenerateArticles extends Command
{
    protected $signature = 'ai:generate
        {--category= : News category ID to filter RSS sources/articles by}
        {--limit=7 : Maximum number of articles to generate}
        {--mode= : draft|auto_publish - only relevant when AI Editor is inactive}';

    protected $description = 'Run the AI Writer -> AI Editor pipeline against active RSS sources (manual/ad-hoc run)';

    public function handle(ArticleGenerationPipeline $pipeline): int
    {
        $categoryId = $this->option('category') ? (int) $this->option('category') : null;
        $limit = max(1, (int) $this->option('limit'));
        $mode = $this->option('mode');

        $summary = $pipeline->run($categoryId, $limit, $mode);

        $this->info("Dibuat: {$summary['created']}, Diterbitkan: {$summary['published']}, Dijadwalkan: {$summary['scheduled']}, Menunggu Review: {$summary['review']}, Ditolak: {$summary['rejected']}, Gagal: {$summary['failed']}");

        foreach ($summary['messages'] as $message) {
            $this->line(' - ' . $message);
        }

        return self::SUCCESS;
    }
}
