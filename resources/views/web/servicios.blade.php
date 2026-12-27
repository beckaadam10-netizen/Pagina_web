<x-web-layout titulo="Servicios" descripcion="Desarrollo a medida, hosting administrado, servidores, bases de datos, respaldos, seguridad y soporte para sistemas empresariales.">
    <section class="pagina con-lineas"><x-lineas />
        <div class="ancho nosotros">
            <div><h1>Tu sistema y todo lo que lo sostiene</h1><p class="entrada suave">Puedes contratar un solo servicio o dejarnos todas las capas a cargo.</p></div>
            <x-capas :categories="$services->pluck('category')->filter()->unique('id')->sortBy('position')" />
        </div>
    </section>
    <div class="suelo"></div>
    <section class="claro bloque">
        <div class="ancho">
            @foreach ($services->groupBy(fn ($service) => $service->category?->name ?? 'Otros servicios') as $grupo => $items)
                <div class="grupo" data-capa-grupo="capa-{{ $items->first()->category?->slug }}">
                    <h2>{{ $grupo }}</h2>
                    @foreach ($items as $service)
                        <article class="servicio" id="{{ $service->slug }}" data-ver="sube">
                            <div><h3>{{ $service->title }}</h3><p class="suave">{{ $service->description }}</p>@if ($foto = $service->mainImage())<img class="imagen" src="{{ $foto->url() }}" alt="{{ $foto->alt }}" width="{{ $foto->width }}" height="{{ $foto->height }}" loading="lazy">@endif</div>
                            <div>@if ($service->benefits)<ul class="lista">@foreach ($service->benefits as $benefit)<li>{{ $benefit }}</li>@endforeach</ul>@endif<a href="{{ route('cotizacion', ['servicio' => $service->slug]) }}" data-cotizar="{{ $service->title }}" class="inline-block font-semibold">Cotizar este servicio</a></div>
                        </article>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
    <x-cierre />
</x-web-layout>
