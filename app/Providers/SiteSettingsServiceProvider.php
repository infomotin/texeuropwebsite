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
        // Register view composer globally so variables are always defined
        View::composer('*', function ($view) {
            $hasTable = false;
            try {
                $hasTable = Schema::hasTable('site_settings');
            } catch (\Exception $e) {
                // Ignore DB exceptions during bootstrapping
            }

            $colors = [
                'primary' => '#003849',
                'accent' => '#107eb6',
                'accent_hover' => '#0d6a9a',
                'accent_light' => '#e8f4f8',
                'dark' => '#1a1a2e',
                'dark_alt' => '#16213e',
                'text_main' => '#2d3748',
                'text_muted' => '#6b7a8d',
                'gold' => '#c8a951',
            ];

            if ($hasTable) {
                $colors = SiteSetting::getColors();
            }

            $view->with('siteColors', $colors);

            $view->with('siteSettings', [
                'show_top_bar' => $hasTable ? SiteSetting::get('show_top_bar', '1') : '1',
                'header_style' => $hasTable ? SiteSetting::get('header_style', 'default') : 'default',
                'header_layout' => $hasTable ? SiteSetting::get('header_layout', 'standard') : 'standard',
                'footer_style' => $hasTable ? SiteSetting::get('footer_style', 'default') : 'default',
                'hero_height' => $hasTable ? SiteSetting::get('hero_height', '600') : '600',
                'section_spacing' => $hasTable ? SiteSetting::get('section_spacing', '100') : '100',
            ]);

            // Website basic settings (company identity, contact, branding)
            $view->with('siteBasic', [
                'website_name' => $hasTable ? SiteSetting::get('website_name', 'TexEurop') : 'TexEurop',
                'website_tagline' => $hasTable ? SiteSetting::get('website_tagline', 'Global Textile & Apparel') : 'Global Textile & Apparel',
                'industry_name' => $hasTable ? SiteSetting::get('industry_name', '') : '',
                'motto' => $hasTable ? SiteSetting::get('motto', '') : '',
                'company_description' => $hasTable ? SiteSetting::get('company_description', '') : '',
                'logo' => $hasTable ? SiteSetting::get('logo', '') : '',
                'footer_logo' => $hasTable ? SiteSetting::get('footer_logo', '') : '',
                'favicon' => $hasTable ? SiteSetting::get('favicon', '') : '',
                'contact_phone' => $hasTable ? SiteSetting::get('contact_phone', '') : '',
                'contact_email' => $hasTable ? SiteSetting::get('contact_email', '') : '',
                'contact_address' => $hasTable ? SiteSetting::get('contact_address', '') : '',
                'google_map_address' => $hasTable ? SiteSetting::get('google_map_address', '') : '',
                'google_map_embed' => $hasTable ? SiteSetting::get('google_map_embed', '') : '',
                'copyright_text' => $hasTable ? SiteSetting::get('copyright_text', 'TexEurop Ltd.') : 'TexEurop Ltd.',
            ]);
        });

        // Dynamically override mail configuration at runtime if table exists
        try {
            if (Schema::hasTable('site_settings')) {
                $mailer = SiteSetting::get('mail_mailer');
                if ($mailer) {
                    config([
                        'mail.default' => $mailer,
                        'mail.mailers.smtp.host' => SiteSetting::get('mail_host', config('mail.mailers.smtp.host')),
                        'mail.mailers.smtp.port' => SiteSetting::get('mail_port', config('mail.mailers.smtp.port')),
                        'mail.mailers.smtp.username' => SiteSetting::get('mail_username', config('mail.mailers.smtp.username')),
                        'mail.mailers.smtp.password' => SiteSetting::get('mail_password', config('mail.mailers.smtp.password')),
                        'mail.mailers.smtp.encryption' => SiteSetting::get('mail_encryption', config('mail.mailers.smtp.encryption')),
                        'mail.from.address' => SiteSetting::get('mail_from_address', config('mail.from.address')),
                        'mail.from.name' => SiteSetting::get('mail_from_name', config('mail.from.name')),
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Ignore DB exceptions during bootstrapping
        }
    }
}
