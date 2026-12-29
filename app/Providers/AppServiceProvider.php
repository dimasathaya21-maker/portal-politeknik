<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        Carbon::setLocale('id');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(
            ['layouts.public', 'layouts.admin', 'home', 'partners.*', 'internships.*', 'news.*', 'announcements.*', 'admin.*'],
            function ($view): void {
                if (! $view->offsetExists('settings')) {
                    $settings = Schema::hasTable('settings')
                        ? Setting::allAsArray()
                        : [];

                    $view->with('settings', $settings);
                }
            }
        );
    }
}
