<?php

use App\Http\Controllers\Web\InicioController;
use App\Http\Controllers\Web\NosotrosController;
use App\Http\Controllers\Web\PlanController;
use App\Http\Controllers\Web\ProductoController;
use App\Http\Controllers\Web\ServicioController;
use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/nosotros', NosotrosController::class)->name('nosotros');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos');
Route::get('/productos/{slug}', [ProductoController::class, 'show'])->name('productos.show');
Route::get('/servicios', ServicioController::class)->name('servicios');
Route::get('/planes', PlanController::class)->name('planes');

Route::get('/contacto', [SolicitudController::class, 'contacto'])->name('contacto');
Route::get('/solicitar-demostracion', [SolicitudController::class, 'demostracion'])->name('demostracion');
Route::get('/solicitar-cotizacion', [SolicitudController::class, 'cotizacion'])->name('cotizacion');

Route::middleware('throttle:solicitudes')->group(function (): void {
    Route::post('/contacto', [SolicitudController::class, 'guardarContacto'])->name('contacto.guardar');
    Route::post('/solicitar-demostracion', [SolicitudController::class, 'guardarDemostracion'])->name('demostracion.guardar');
    Route::post('/solicitar-cotizacion', [SolicitudController::class, 'guardarCotizacion'])->name('cotizacion.guardar');
});

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots']);
