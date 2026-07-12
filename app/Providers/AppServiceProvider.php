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
        Menu::observe(MenuObserver::class);

        // Register TranslationObserver for other models
        \App\Models\ContentBlock::observe(\App\Observers\TranslationObserver::class);
        \App\Models\Post::observe(\App\Observers\TranslationObserver::class);
        \App\Models\Page::observe(\App\Observers\TranslationObserver::class);
        \App\Models\Product::observe(\App\Observers\TranslationObserver::class);
        \App\Models\ProductCategory::observe(\App\Observers\TranslationObserver::class);
        \App\Models\JobCircular::observe(\App\Observers\TranslationObserver::class);
        \App\Models\Notice::observe(\App\Observers\TranslationObserver::class);
        \App\Models\Slider::observe(\App\Observers\TranslationObserver::class);
        \App\Models\DigitalProductPassport::observe(\App\Observers\TranslationObserver::class);
    }
}
