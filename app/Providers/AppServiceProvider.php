<?php

namespace App\Providers;

use App\Models\ContentBlock;
use App\Models\Menu;
use App\Observers\ContentBlockObserver;
use App\Observers\MenuObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\LanguageService::class);
    }

    public function boot(): void
    {
        ContentBlock::observe(ContentBlockObserver::class);
        Menu::observe(MenuObserver::class);
    }
}
