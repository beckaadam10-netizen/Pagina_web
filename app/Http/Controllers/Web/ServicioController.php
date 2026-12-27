<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServicioController extends Controller
{
    public function __invoke(): View
    {
        return view('web.servicios', [
            'services' => Service::published()->with(['category', 'media'])->orderBy('position')->get(),
        ]);
    }
}
