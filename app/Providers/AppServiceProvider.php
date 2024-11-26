<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
        Model::unguard();
        Response::macro('Success', function ($message, $data) {
            return response([
                'status' => 200,
                'message' => $message,
                'data' => $data,
            ], 200);
        });
        Response::macro('Failed', function ($message, $data, $status = 400) {
            return response([
                'status' => $status,
                'message' => $message,
                'data' => $data,
            ], $status);
        });

        RateLimiter::for('like', function (Request $request) {
//            return Limit::perMinute(4)->by($request->ip());
        });
    }
}
