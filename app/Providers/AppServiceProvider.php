<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Sin rutas de acceso ni de registro hasta configurar el panel.
        Fortify::ignoreRoutes();
    }

    public function boot(): void
    {
        // En desarrollo, avisa de consultas N+1 y de campos no asignables.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
