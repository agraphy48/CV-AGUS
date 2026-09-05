<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use App\Models\RssSource;
use Illuminate\Database\Seeder;

class RssSourceSeeder extends Seeder
{
    /**
     * Seeds the starting RSS sources for the AI Generator.
     *
     * Verified live before seeding (2026-09-05). Two feeds from the requested list were dropped:
     * - Kompas Tekno (https://tekno.kompas.com/rss) - returns HTTP 404; tried several known URL
     *   variants (tekno.kompas.com/rss.xml, www.kompas.com/rss/tekno, amp.kompas.com/tekno/rss,
     *   etc.) and none resolved. Kompas appears to no longer expose a public RSS feed for this
     *   section.
     * - Liputan6 Tekno: the requested URL (https://www.liputan6.com/tekno/rss) also 404s, but a
     *   working equivalent feed was found and used instead: https://feed.liputan6.com/rss/tekno
     *   (HTTP 200, valid RSS 2.0, ~50 items).
     *
     * All other 8 feeds resolved as valid RSS/Atom with HTTP 200.
     */
    public function run(): void
    {
        $teknologi = NewsCategory::where('slug', 'teknologi')->first();

        $sources = [
            ['name' => 'TechCrunch', 'url' => 'https://techcrunch.com/feed/'],
            ['name' => 'The Verge', 'url' => 'https://www.theverge.com/rss/index.xml'],
            ['name' => 'Wired', 'url' => 'https://www.wired.com/feed/rss'],
            ['name' => 'Ars Technica', 'url' => 'http://feeds.arstechnica.com/arstechnica/index'],
            ['name' => 'MIT Technology Review', 'url' => 'https://www.technologyreview.com/feed/'],
            ['name' => 'IEEE Spectrum Robotics', 'url' => 'https://spectrum.ieee.org/feeds/topic/robotics.rss'],
            ['name' => 'DetikInet', 'url' => 'https://inet.detik.com/rss'],
            ['name' => 'Liputan6 Tekno', 'url' => 'https://feed.liputan6.com/rss/tekno'],
            ['name' => 'CNN Indonesia Teknologi', 'url' => 'https://www.cnnindonesia.com/teknologi/rss'],
        ];

        foreach ($sources as $source) {
            RssSource::updateOrCreate(
                ['url' => $source['url']],
                [
                    'name' => $source['name'],
                    'category_id' => $teknologi?->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
