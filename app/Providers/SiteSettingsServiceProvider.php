<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SiteSettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        View::composer('*', function ($view) {
            $view->with('siteColors', SiteSetting::getColors());
            $view->with('siteSettings', [
                'show_top_bar' => SiteSetting::get('show_top_bar', '1'),
                'header_style' => SiteSetting::get('header_style', 'default'),
                'header_layout' => SiteSetting::get('header_layout', 'standard'),
                'footer_style' => SiteSetting::get('footer_style', 'default'),
                'hero_height' => SiteSetting::get('hero_height', '600'),
                'section_spacing' => SiteSetting::get('section_spacing', '100'),
            ]);
        });
    }
}
