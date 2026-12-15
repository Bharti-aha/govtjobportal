<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ErrorReports\ErrorReportResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\ErrorReport;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Site pulse';

    protected ?string $description = 'Live snapshot of jobs, content and engagement';

    protected function getStats(): array
    {
        $activeJobs = Post::query()->published()->ofType('job')
            ->where(fn ($q) => $q->whereNull('last_date')->orWhere('last_date', '>=', now()->toDateString()))
            ->count();

        $closingSoon = Post::query()->published()->ofType('job')
            ->whereBetween('last_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->count();

        $published = Post::query()->published()->count();
        $openErrors = ErrorReport::query()->where('status', 'open')->count();
        $subscribers = Subscriber::query()->where('is_active', true)->count();
        $drafts = Post::query()->where('status', 'draft')->count();

        return [
            Stat::make('Active Jobs', (string) $activeJobs)
                ->description('Open Sarkari openings')
                ->descriptionIcon(Heroicon::OutlinedBriefcase)
                ->descriptionColor('success')
                ->icon(Heroicon::OutlinedBriefcase)
                ->chart([2, 3, 3, 4, 3, 5, $activeJobs])
                ->chartColor('success')
                ->color('success')
                ->url(PostResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-success']),

            Stat::make('Closing in 7 days', (string) $closingSoon)
                ->description('Need attention soon')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->descriptionColor('warning')
                ->icon(Heroicon::OutlinedClock)
                ->chart([1, 0, 2, 1, 0, 1, $closingSoon])
                ->chartColor('warning')
                ->color('warning')
                ->url(PostResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-warning']),

            Stat::make('Published posts', (string) $published)
                ->description('All live content types')
                ->descriptionIcon(Heroicon::OutlinedNewspaper)
                ->descriptionColor('info')
                ->icon(Heroicon::OutlinedDocumentText)
                ->chart([4, 5, 6, 7, 8, 8, $published])
                ->chartColor('info')
                ->color('info')
                ->url(PostResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-info']),

            Stat::make('Open error reports', (string) $openErrors)
                ->description($openErrors ? 'Needs review' : 'All clear')
                ->descriptionIcon($openErrors ? Heroicon::OutlinedExclamationTriangle : Heroicon::OutlinedCheckCircle)
                ->descriptionColor($openErrors ? 'danger' : 'success')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->chart([0, 1, 0, 2, 1, 0, $openErrors])
                ->chartColor('danger')
                ->color('danger')
                ->url(ErrorReportResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-danger']),

            Stat::make('Subscribers', (string) $subscribers)
                ->description('Alert list signups')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->descriptionColor('primary')
                ->icon(Heroicon::OutlinedBell)
                ->chart([0, 1, 1, 2, 2, 3, $subscribers])
                ->chartColor('primary')
                ->color('primary')
                ->url(SubscriberResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-primary']),

            Stat::make('Drafts', (string) $drafts)
                ->description('Waiting to publish')
                ->descriptionIcon(Heroicon::OutlinedPencilSquare)
                ->descriptionColor('gray')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->chart([2, 1, 3, 2, 1, 0, $drafts])
                ->chartColor('gray')
                ->color('gray')
                ->url(PostResource::getUrl('index'))
                ->extraAttributes(['class' => 'fi-stat-tint fi-stat-tint-gray']),
        ];
    }
}
