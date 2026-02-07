<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone'));
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        if (!defined('COOKIE_ACTIVE_LANG') || !defined('DEFAULT_LANG')) {
            $constantsPath = base_path('constants.php');
            if (is_file($constantsPath)) {
                require_once $constantsPath;
            }
        }

        $cookieKey = defined('COOKIE_ACTIVE_LANG') ? COOKIE_ACTIVE_LANG : 'active_lang';
        $defaultLang = defined('DEFAULT_LANG') ? DEFAULT_LANG : 'en';
        $locale = !empty($_COOKIE[$cookieKey]) ? $_COOKIE[$cookieKey] : $defaultLang;
        app()->setLocale($locale);
        if (Schema::hasTable('settings')) {
            $settings = \App\Models\Settings::all();
            foreach ($settings as $setting) {
                config(["global.$setting->name" => $setting->value]);
            }
        }
    }
}
