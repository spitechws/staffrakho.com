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
        Paginator::useBootstrapFive();
        if (Schema::hasTable('settings'))
        {
            $settings = \App\Models\Settings::all();
            foreach ($settings as $setting)
            {
                config(["global.$setting->name" => $setting->value]);
            }
        }
    }
}
