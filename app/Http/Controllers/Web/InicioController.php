<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('web.inicio', [
            'page' => Page::published()->where('slug', 'inicio')->firstOrFail(),
            'about' => Page::published()->with('media')->where('slug', 'nosotros')->first(),
            'products' => Product::published()->where('is_featured', true)->with(['features', 'media'])->orderBy('position')->get(),
            'services' => Service::published()->with('category')->orderBy('position')->get(),
        ]);
    }
}
