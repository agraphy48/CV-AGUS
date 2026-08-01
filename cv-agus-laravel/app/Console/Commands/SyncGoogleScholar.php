<?php

namespace App\Console\Commands;

use App\Services\GoogleScholarService;
use Illuminate\Console\Command;

class SyncGoogleScholar extends Command
{
    protected $signature = 'scholar:sync {--max=100 : Maximum publications to fetch}';

    protected $description = 'Sync publications from Google Scholar profile into the database';

    public function handle(GoogleScholarService $service): int
    {
        $this->info('Fetching publications from Google Scholar...');

        $publications = $service->fetchPublications((int) $this->option('max'));
        $this->line('Found ' . count($publications) . ' publications.');

        if (count($publications) === 0) {
            $this->warn('No publications fetched. Check the Scholar ID and network access.');

            return self::FAILURE;
        }

        $stats = $service->sync($publications);

        $this->info("Added: {$stats['added']}");
        $this->info("Updated: {$stats['updated']}");

        if ($stats['failed'] > 0) {
            $this->error("Failed: {$stats['failed']}");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
