<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class NosotrosController extends Controller
{
    public function __invoke(): View
    {
        return view('web.nosotros', [
            'page' => Page::published()->with('media')->where('slug', 'nosotros')->firstOrFail(),
        ]);
    }
}
