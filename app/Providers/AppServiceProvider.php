<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Support\Inbox;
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
        View::composer(['components.navbar', 'layouts.admin', 'components.inbox-tabs'], function ($view) {
            if ($user = auth()->user()) {
                $view->with('unread', once(fn () => Inbox::counts($user)));
            }
        });
        View::composer('components.navbar', function ($view) {
            $view->with('isProvider', auth()->check() && ProviderApplication::where('user_id', auth()->id())
                ->where('status', ProviderApplication::STATUS_APPROVED)->exists());
            $view->with('upcoming', auth()->check() ? Booking::where('user_id', auth()->id())
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])->count() : 0);
        });
    }
}
