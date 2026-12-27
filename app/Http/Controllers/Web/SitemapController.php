<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect(['inicio', 'nosotros', 'productos', 'servicios', 'planes', 'contacto', 'demostracion', 'cotizacion'])
            ->map(fn (string $name) => ['loc' => route($name), 'lastmod' => null])
            ->concat(Product::published()->orderBy('position')->get()->map(fn (Product $product) => [
                'loc' => route('productos.show', $product->slug),
                'lastmod' => $product->updated_at?->toAtomString(),
            ]));

        return response()->view('web.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        // Solo producción debe aparecer en buscadores.
        $rules = app()->isProduction() ? "Disallow: /admin\n\nSitemap: ".route('sitemap') : 'Disallow: /';

        return response("User-agent: *\n{$rules}\n")->header('Content-Type', 'text/plain');
    }
}
