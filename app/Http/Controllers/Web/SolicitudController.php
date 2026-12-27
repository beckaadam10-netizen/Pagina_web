<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactoRequest;
use App\Http\Requests\CotizacionRequest;
use App\Http\Requests\DemostracionRequest;
use App\Http\Requests\SolicitudRequest;
use App\Models\ContactInquiry;
use App\Models\DemoRequest;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/** Formularios públicos: solo guardan la solicitud, no envían correos. */
class SolicitudController extends Controller
{
    public function contacto(): View
    {
        return view('web.contacto');
    }

    public function demostracion(): View
    {
        return view('web.demostracion', ['products' => Product::published()->orderBy('position')->get()]);
    }

    public function cotizacion(): View
    {
        return view('web.cotizacion', [
            'servicio' => Service::published()->where('slug', (string) request()->string('servicio'))->value('title'),
        ]);
    }

    public function guardarContacto(ContactoRequest $request): JsonResponse|RedirectResponse
    {
        return $this->save($request, ContactInquiry::class);
    }

    public function guardarDemostracion(DemostracionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->save($request, DemoRequest::class);
    }

    public function guardarCotizacion(CotizacionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->save($request, QuoteRequest::class);
    }

    private function save(SolicitudRequest $request, string $model): JsonResponse|RedirectResponse
    {
        // Al robot se le responde igual, para no darle pistas, pero no se guarda nada.
        if (! $request->isSpam()) {
            $model::create($request->validated());
        }

        return $request->expectsJson()
            ? response()->json(['message' => $request->confirmation()], 201)
            : back()->with('enviado', $request->confirmation());
    }
}
