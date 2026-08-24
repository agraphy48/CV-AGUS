<?php

namespace App\Filament\Widgets;

use App\Models\AdBanner;
use App\Models\NewsArticle;
use App\Models\NewsComment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsAnalyticsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected static ?int $sort = 2;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Berita', NewsArticle::count())
                ->description(NewsArticle::where('status', 'published')->count() . ' terbit')
                ->descriptionIcon('heroicon-o-newspaper')
                ->color('primary'),

            Stat::make('Total Pageviews', number_format(NewsArticle::sum('pageviews')))
                ->description('Traffic kumulatif artikel')
                ->descriptionIcon('heroicon-o-eye')
                ->color('info'),

            Stat::make('Menunggu Review', NewsArticle::where('status', 'pending_review')->count())
                ->description('Perlu peninjauan editor')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Komentar', NewsComment::count())
                ->description(NewsComment::where('is_approved', true)->count() . ' disetujui')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right')
                ->color('success'),

            Stat::make('Banner Aktif', AdBanner::active()->count())
                ->description('Total klik: ' . AdBanner::sum('clicks'))
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('danger'),
        ];
    }
}
