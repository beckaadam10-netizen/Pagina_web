<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class PlanController extends Controller
{
    public function __invoke(): View
    {
        return view('web.planes', [
            'products' => Product::published()
                ->with(['features', 'plans' => fn ($q) => $q->where('is_active', true)->with('features')])
                ->orderBy('position')
                ->get(),
        ]);
    }
}
