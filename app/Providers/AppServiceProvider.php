<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = auth()->user();

            $unreadCount = $user
                ? $user->unreadNotifications()->count()
                : 0;

            $view->with([
                'unreadCount' => $unreadCount,
                'unreadNotifications' => $unreadCount,
            ]);
        });
    }
}
