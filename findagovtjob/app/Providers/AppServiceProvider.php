<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Department;
use App\Models\Qualification;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\State;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // WAMP default MyISAM key limit; keep indexes safe for utf8mb4.
        Builder::defaultStringLength(191);

        View::composer([
            'layouts.public',
            'partials.topbar',
            'partials.header',
            'partials.footer',
            'partials.sidebar',
            'partials.category-bar',
            'partials.banner',
            'public.*',
        ], function ($view) {
            static $shared;

            if ($shared === null) {
                try {
                    $shared = [
                        'siteSettings' => Setting::site(),
                        'policyPages' => SitePage::query()
                            ->published()
                            ->whereIn('slug', ['about', 'contact', 'privacy', 'disclaimer', 'editorial-policy', 'faq'])
                            ->get()
                            ->keyBy('slug'),
                        'siteDepartments' => Department::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
                        'siteQualifications' => Qualification::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
                        'siteStates' => State::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
                        'headerBanners' => Banner::query()->forPosition('header')->get(),
                        'sidebarBanners' => Banner::query()->forPosition('sidebar')->get(),
                        'inArticleBanners' => Banner::query()->forPosition('in_article')->get(),
                        'inFeedBanners' => Banner::query()->forPosition('in_feed')->get(),
                        'footerBanners' => Banner::query()->forPosition('footer')->get(),
                    ];
                } catch (\Throwable) {
                    $shared = [
                        'siteSettings' => Setting::siteDefaults(),
                        'policyPages' => collect(),
                        'siteDepartments' => collect(),
                        'siteQualifications' => collect(),
                        'siteStates' => collect(),
                        'headerBanners' => collect(),
                        'sidebarBanners' => collect(),
                        'inArticleBanners' => collect(),
                        'inFeedBanners' => collect(),
                        'footerBanners' => collect(),
                    ];
                }
            }

            $view->with($shared);
        });
    }
}
