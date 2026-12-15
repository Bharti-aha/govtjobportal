<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class AdminHeroWidget extends Widget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = -20;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.admin-hero';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = Auth::user();

        return [
            'name' => $user?->name ?? 'Admin',
            'dateLabel' => now('Asia/Kolkata')->format('l, d M Y'),
            'timeLabel' => now('Asia/Kolkata')->format('h:i A').' IST',
            'jobsToday' => Post::query()
                ->published()
                ->ofType('job')
                ->whereDate('published_at', today())
                ->count(),
            'totalLive' => Post::query()->published()->count(),
        ];
    }
}
