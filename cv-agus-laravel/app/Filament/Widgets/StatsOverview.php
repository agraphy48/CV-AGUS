<?php

namespace App\Filament\Widgets;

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
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStatsColumns(): int | array
    {
        return [
            'sm' => 2,
            'lg' => 3,
            'xl' => 5,
            '2xl' => 5,
        ];
    }

    protected function getStats(): array
    {
        $profile = Profile::first();
        $totalPublications = Publication::count();
        $totalCitations = Publication::sum('citation_count');
        $scopusCount = Publication::where('indexation', 'Scopus')->count();
        $activeWork = WorkExperience::where('is_current', true)->count();
        $totalProjects = Project::count();

        return [
            Stat::make('Total Publikasi', $totalPublications)
                ->description(($scopusCount > 0 ? "$scopusCount Terindeks Scopus" : 'Semua publikasi'))
                ->descriptionIcon('heroicon-o-document-text')
                ->color('warning')
                ->chart([7, 3, 10, 5, 15, 8, 12]),

            Stat::make('Total Sitasi', $totalCitations)
                ->description('Dari Google Scholar' . ($profile ? " • h-index: {$profile->h_index}" : ''))
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success')
                ->chart([20, 35, 28, 45, 38, 52, 60]),

            Stat::make('Mata Kuliah', Course::count())
                ->description('Tersebar di berbagai program')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('PkM & Pengabdian', PkmProject::count())
                ->description('Kegiatan masyarakat')
                ->descriptionIcon('heroicon-o-globe-alt')
                ->color('info'),

            Stat::make('Buku & HKI', BookHki::count())
                ->description('Publikasi buku ajar dan HKI')
                ->descriptionIcon('heroicon-o-bookmark-square')
                ->color('danger'),

            Stat::make('Sertifikasi', Certification::count())
                ->description('Kompetensi Profesi & Teknis')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),

            Stat::make('Penghargaan', Award::count())
                ->description('Prestasi akademik')
                ->descriptionIcon('heroicon-o-trophy')
                ->color('warning'),

            Stat::make('Organisasi', Organization::count())
                ->description('Keanggotaan aktif')
                ->descriptionIcon('heroicon-o-building-library')
                ->color('info'),

            Stat::make('Pengalaman Profesional', WorkExperience::count())
                ->description(($activeWork > 0 ? "$activeWork posisi aktif saat ini" : 'Riwayat pekerjaan'))
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('primary'),

            Stat::make('Proyek', $totalProjects)
                ->description('Pekerjaan yang telah dikerjakan')
                ->descriptionIcon('heroicon-o-folder')
                ->color('danger'),
        ];
    }
}
