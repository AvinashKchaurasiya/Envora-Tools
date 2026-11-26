<?php

namespace App\Providers;

use App\Contracts\Repositories\ToolCategoryRepositoryInterface;
use App\Contracts\Repositories\ToolRepositoryInterface;
use App\Contracts\Repositories\WebsiteSettingRepositoryInterface;
use App\Repositories\EloquentToolCategoryRepository;
use App\Repositories\EloquentToolRepository;
use App\Repositories\EloquentWebsiteSettingRepository;
use App\View\Composers\ToolMenuComposer;
use App\View\Composers\WebsiteSettingComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            WebsiteSettingRepositoryInterface::class,
            EloquentWebsiteSettingRepository::class,
        );
        $this->app->bind(ToolCategoryRepositoryInterface::class, EloquentToolCategoryRepository::class);
        $this->app->bind(ToolRepositoryInterface::class, EloquentToolRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', WebsiteSettingComposer::class);
        View::composer('layouts.app', ToolMenuComposer::class);
    }
}
