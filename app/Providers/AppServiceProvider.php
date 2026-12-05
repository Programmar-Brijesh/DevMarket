<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('helpers.php'))) {
            require_once app_path('helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Services\MailConfigService::applyConfig();

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with([
                'siteName'         => \App\Models\Setting::siteName(),
                'siteTitle'        => \App\Models\Setting::siteTitle(),
                'siteLogo'         => \App\Models\Setting::logoUrl('main'),
                'siteDarkLogo'     => \App\Models\Setting::logoUrl('dark'),
                'loginLogo'        => \App\Models\Setting::logoUrl('login'),
                'siteFavicon'      => \App\Models\Setting::faviconUrl(),
                'platformSettings' => [
                    'site_name'       => \App\Models\Setting::siteName(),
                    'site_title'      => \App\Models\Setting::siteTitle(),
                    'site_logo'       => \App\Models\Setting::logoUrl('main'),
                    'site_dark_logo'  => \App\Models\Setting::logoUrl('dark'),
                    'login_logo'      => \App\Models\Setting::logoUrl('login'),
                    'site_favicon'    => \App\Models\Setting::faviconUrl(),
                    'currency_symbol' => \App\Models\Setting::get('currency_symbol', '$'),
                    'currency_code'   => \App\Models\Setting::get('currency_code', 'USD'),
                    'site_email'      => \App\Models\Setting::get('site_email', 'support@projecthub.com'),
                ],
            ]);
        });
    }
}
