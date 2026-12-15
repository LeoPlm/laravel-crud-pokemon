<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // La mise en page utilise Bootstrap : les liens de pagination aussi
        Paginator::useBootstrapFive();
    }
}
