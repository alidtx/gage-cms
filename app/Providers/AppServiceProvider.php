<?php

namespace App\Providers;

use App\Models\GlobalSetting;
use App\Models\Industry;
use App\Models\Solution;
use App\Models\User;
use App\Services\FrontendSeo;
use App\Services\FrontendSocialLinks;
use App\View\Composers\TopbarComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(FrontendSocialLinks::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-users', fn (User $user): bool => (int) config('access.user_manager_id') > 0
            && $user->id === (int) config('access.user_manager_id'));

        Vite::prefetch(concurrency: 3);
        View::composer('frontend.partials.header', TopbarComposer::class);
        View::composer('frontend.partials.navbar', function (\Illuminate\View\View $view): void {
            $view->with('navigationIndustries', $view->getData()['navigationIndustries'] ?? Industry::published()->orderBy('id')->get(['id', 'title', 'slug']));
        });
        View::composer(['frontend.layouts.app', 'frontend.pages.*'], function (\Illuminate\View\View $view): void {
            $view->with('socialLinks', app(FrontendSocialLinks::class)->all());
        });
        View::composer(['frontend.layouts.app', 'frontend.pages.gage-security'], function (\Illuminate\View\View $view): void {
            $view->with('navigationSolutions', $view->getData()['navigationSolutions'] ?? Solution::published()->ordered()->get(['id', 'title', 'slug']));
        });
        View::composer('frontend.layouts.app', function (\Illuminate\View\View $view): void {
            $global = GlobalSetting::with(['defaultOgImage', 'defaultTwitterImage'])->orderBy('id')->first() ?? new GlobalSetting;
            $view->with('globalSetting', $global);
            $view->with('seo', app(FrontendSeo::class)->resolve($global, $view->getData()['pageSeo'] ?? []));
        });
    }
}
