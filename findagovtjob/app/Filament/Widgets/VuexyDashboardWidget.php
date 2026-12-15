<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ErrorReports\ErrorReportResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\ErrorReport;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class VuexyDashboardWidget extends Widget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = -30;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.vuexy-dashboard';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = Auth::user();

        $activeJobs = Post::query()->published()->ofType('job')
            ->where(fn ($q) => $q->whereNull('last_date')->orWhere('last_date', '>=', now()->toDateString()))
            ->count();

        $closingSoon = Post::query()->published()->ofType('job')
            ->whereBetween('last_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->count();

        $published = Post::query()->published()->count();
        $drafts = Post::query()->where('status', 'draft')->count();
        $openErrors = ErrorReport::query()->where('status', 'open')->count();
        $subscribers = Subscriber::query()->where('is_active', true)->count();
        $jobsToday = Post::query()->published()->ofType('job')->whereDate('published_at', today())->count();

        $byType = [
            'Jobs' => Post::query()->published()->ofType('job')->count(),
            'Results' => Post::query()->published()->ofType('result')->count(),
            'Admit Cards' => Post::query()->published()->ofType('admit_card')->count(),
            'Answer Keys' => Post::query()->published()->ofType('answer_key')->count(),
            'News' => Post::query()->published()->ofType('news')->count(),
            'Syllabus' => Post::query()->published()->ofType('syllabus')->count(),
        ];

        $maxType = max(1, ...array_values($byType));

        $monthLabels = [];
        $monthCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthLabels[] = $month->format('M');
            $monthCounts[] = Post::query()
                ->published()
                ->whereYear('published_at', $month->year)
                ->whereMonth('published_at', $month->month)
                ->count();
        }

        $maxMonth = max(1, ...$monthCounts);

        return [
            'name' => $user?->name ?? 'Admin',
            'jobsToday' => $jobsToday,
            'activeJobs' => $activeJobs,
            'subscribers' => $subscribers,
            'published' => $published,
            'openErrors' => $openErrors,
            'closingSoon' => $closingSoon,
            'drafts' => $drafts,
            'byType' => $byType,
            'maxType' => $maxType,
            'monthLabels' => $monthLabels,
            'monthCounts' => $monthCounts,
            'maxMonth' => $maxMonth,
            'postsUrl' => PostResource::getUrl('index'),
            'createPostUrl' => PostResource::getUrl('create'),
            'subscribersUrl' => SubscriberResource::getUrl('index'),
            'errorsUrl' => ErrorReportResource::getUrl('index'),
        ];
    }
}
