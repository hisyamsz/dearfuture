<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('dearfuture-write', function (Request $request) {
            return Limit::perHour(10)
                ->by($request->ip())
                ->response(function () {
                    return response(
                        'You have sent several letters in a short time. Wait a little while before writing another.',
                        429
                    );
                });
        });

        RateLimiter::for('dearfuture-open', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->ip())
                ->response(function () {
                    return response(
                        'You have made several requests in a short time. Wait a moment and try again.',
                        429
                    );
                });
        });

        RateLimiter::for('dearfuture-actions', function (Request $request) {
            return Limit::perMinute(15)
                ->by($request->ip())
                ->response(function () {
                    return response(
                        'You have made several requests in a short time. Wait a moment and try again.',
                        429
                    );
                });
        });
    }
}
