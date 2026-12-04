<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Schema;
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
        View::composer('*', function ($view) {
            if (auth()->check() && Schema::hasTable('notifications')) {
                $view->with([
                    'globalNotifications' => Notification::where('user_id', auth()->id())->latest()->take(10)->get(),
                    'unreadNotificationCount' => Notification::where('user_id', auth()->id())->where('is_read', false)->count(),
                ]);
            }
        });
    }
}