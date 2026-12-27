<?php

namespace App\Providers;

use App\Models;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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

        // Nombres estables en la base, independientes de las clases PHP.
        Relation::enforceMorphMap([
            'user' => Models\User::class,
            'category' => Models\Category::class,
            'product' => Models\Product::class,
            'plan' => Models\Plan::class,
            'service' => Models\Service::class,
            'page' => Models\Page::class,
            'media' => Models\Media::class,
            'setting' => Models\Setting::class,
            'contact_inquiry' => Models\ContactInquiry::class,
            'demo_request' => Models\DemoRequest::class,
            'quote_request' => Models\QuoteRequest::class,
        ]);

        RateLimiter::for('solicitudes', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
    }
}
