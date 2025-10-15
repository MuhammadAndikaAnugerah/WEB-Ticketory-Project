<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Auth\Http\Responses\LoginResponse as FilamentLoginResponse;
use Filament\Auth\Http\Responses\LogoutResponse as FilamentLogoutResponse;
use App\Http\Responses\LoginResponse;
use App\Http\Responses\LogoutResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The container singletons that should be registered.
     *
     * @var array<class-string, class-string>
     */
    public $singletons = [
        FilamentLoginResponse::class => LoginResponse::class,
        FilamentLogoutResponse::class => LogoutResponse::class,
    ];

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
        //
    }
}
