<?php

namespace App\Providers;

use App\Models\Booking;
use Illuminate\Support\Facades\View;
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
        View::composer('components.navbar', function ($view) {
            $view->with('upcoming', auth()->check() ? Booking::where('user_id', auth()->id())
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])->count() : 0);
        });
    }
}
