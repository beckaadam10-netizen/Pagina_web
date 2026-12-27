<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        return view('web.productos.index', [
            'products' => Product::published()->with(['features', 'media'])->orderBy('position')->get(),
            'sistemas' => Page::published()->where('slug', 'inicio')->first()?->sections,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::published()
            ->with(['features', 'media', 'faqs' => fn ($q) => $q->where('is_active', true), 'plans' => fn ($q) => $q->where('is_active', true)->with('features')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('web.productos.show', compact('product'));
    }
}
