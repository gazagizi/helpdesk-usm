<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Gate;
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
        // Di server online, semua link dan form wajib https (proxy hosting tidak selalu
        // mengirim header X-Forwarded-Proto, sehingga Laravel mengira koneksinya http).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::define('manage-ticket', function ($user, Ticket $ticket) {
            return (int) $user->id === (int) $ticket->user_id;
        });
    }
}
