<?php

namespace App\Providers;

use App\Models\Salle;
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
        View::composer('partials.salles-nav', fn ($view) => $view->with('navSalles', Salle::orderBy('id')->get()));
    }
}
