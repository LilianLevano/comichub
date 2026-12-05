<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        URL::forceHttps(str_starts_with((string) config('app.url'), 'https://'));

        $this->configureRateLimiting();
    }

    /**
     * Limit how often a visitor can submit forms that write data or send mail,
     * so they cannot be used to spam the site or the admin mailbox.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('forms', function (Request $request): array {
            $visitor = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return [
                Limit::perMinute(10)->by('minute:'.$visitor),
                Limit::perHour(60)->by('hour:'.$visitor),
            ];
        });
    }
}
