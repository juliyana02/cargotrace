<?php

namespace App\Providers;

use App\Models\ShipmentException;
use App\Models\UserNotification;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('vendor.pagination.cargotrace');

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();

            $view->with([
                'openExceptionCount' => $user && $user->isAdmin()
                    ? ShipmentException::where('status', 'open')->count()
                    : 0,
                'unreadCount' => $user
                    ? UserNotification::where('user_id', $user->id)->whereNull('read_at')->count()
                    : 0,
                'cartCount' => $user && $user->isCustomer()
                    ? (int) array_sum((array) session('cart', []))
                    : 0,
            ]);
        });
    }
}
