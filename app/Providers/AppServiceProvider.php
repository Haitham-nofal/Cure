<?php

namespace App\Providers;

use App\Repositories\Contracts\DoctorRepositoryInterface;
use App\Repositories\DoctorRepository;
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
        $this->app->bind(
            DoctorRepositoryInterface::class,
            DoctorRepository::class
        );
    }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    RateLimiter::for('auth-otp', function (Request $request) {
      return Limit::perMinute(5)->by($request->input('phone') ?: $request->ip());
    });

    RateLimiter::for('auth-verify', function (Request $request) {
      return Limit::perMinute(10)->by($request->input('phone') ?: $request->ip());
    });

    RateLimiter::for('auth-token', function (Request $request) {
      return Limit::perMinute(20)->by($request->input('phone') ?: $request->ip());
    });

    RateLimiter::for('auth-resend', function (Request $request) {
      return Limit::perMinute(2)->by($request->input('phone') ?: $request->ip());
    });
    
      RateLimiter::for('auth-reset-password', function (Request $request) {
        return Limit::perMinute(5)->by($request->input('phone') ?: $request->ip());
    });
    
    RateLimiter::for('google', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
  }
}
