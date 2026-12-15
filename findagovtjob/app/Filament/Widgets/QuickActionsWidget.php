<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\SendAlerts;
use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\ErrorReports\ErrorReportResource;
use App\Filament\Resources\Exams\ExamResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = -10;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quick-actions';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'actions' => [
                [
                    'label' => 'New Job Post',
                    'hint' => 'Publish a Sarkari vacancy',
                    'url' => PostResource::getUrl('create'),
                    'tone' => 'emerald',
                    'icon' => 'briefcase',
                ],
                [
                    'label' => 'All Posts',
                    'hint' => 'Jobs, results & more',
                    'url' => PostResource::getUrl('index'),
                    'tone' => 'sky',
                    'icon' => 'stack',
                ],
                [
                    'label' => 'Exam Hubs',
                    'hint' => 'Manage exam pages',
                    'url' => ExamResource::getUrl('index'),
                    'tone' => 'indigo',
                    'icon' => 'academic',
                ],
                [
                    'label' => 'Banners / Ads',
                    'hint' => 'Update creatives',
                    'url' => BannerResource::getUrl('index'),
                    'tone' => 'amber',
                    'icon' => 'photo',
                ],
                [
                    'label' => 'Departments',
                    'hint' => 'SSC, Railway, UPSC…',
                    'url' => DepartmentResource::getUrl('index'),
                    'tone' => 'teal',
                    'icon' => 'building',
                ],
                [
                    'label' => 'Subscribers',
                    'hint' => 'Alert list health',
                    'url' => SubscriberResource::getUrl('index'),
                    'tone' => 'rose',
                    'icon' => 'bell',
                ],
                [
                    'label' => 'Send Alerts',
                    'hint' => 'Email active subscribers',
                    'url' => SendAlerts::getUrl(),
                    'tone' => 'indigo',
                    'icon' => 'bell',
                ],
                [
                    'label' => 'Error Reports',
                    'hint' => 'User feedback inbox',
                    'url' => ErrorReportResource::getUrl('index'),
                    'tone' => 'orange',
                    'icon' => 'alert',
                ],
                [
                    'label' => 'View Website',
                    'hint' => 'Open public site',
                    'url' => url('/'),
                    'tone' => 'navy',
                    'icon' => 'globe',
                    'external' => true,
                ],
            ],
        ];
    }
}
