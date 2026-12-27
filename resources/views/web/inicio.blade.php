<x-web-layout :titulo="$page->seo_title" :descripcion="$page->seo_description">
    @php($sistemas = $page->sections ?? [])
    <section class="portada con-lineas">
        <x-lineas />
        <div class="ancho">
            <div class="portada-texto">
                <h1 class="palabras">@foreach (explode(' ', $page->title) as $palabra)<span style="--i:{{ $loop->index }}">{{ $palabra }}</span> @endforeach</h1>
                <p class="entrada">{{ $page->intro }}</p>
                <div class="acciones">
                    <a class="boton" href="{{ route('cotizacion') }}" data-cotizar>Solicitar cotización</a>
                    <a class="boton linea" href="{{ route('productos') }}">Conocer nuestros productos</a>
                </div>
            </div>
            @if ($sistemas)<x-laptop-viva :sistemas="$sistemas" />@endif
        </div>
        <div class="suelo"></div>
        <div class="ancho mandos">
            <div class="fichas" role="group" aria-label="Elegir ejemplo de sistema">
                @foreach ($sistemas as $sistema)<button type="button" class="tono-{{ $sistema['color'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $sistema['title'] }}</button>@endforeach
            </div>
            <button type="button" class="pausa" aria-pressed="false">Pausar movimiento</button>
        </div>
    </section>

    <x-cinta />

    @if ($sistemas)<x-a-medida :sistemas="$sistemas" />@endif

    @if ($products->isNotEmpty())
        <section class="vino bloque">
            <div class="ancho">
                <div class="encabezado" data-ver="sube"><h2>¿Prefieres uno ya listo?</h2><p class="entrada suave">También tenemos productos propios que usas por suscripción, con hosting, soporte y actualizaciones.</p></div>
                @foreach ($products as $product)
                    <div class="producto producto-fila">
                        <div class="producto-texto" data-ver="izquierda">
                            <h3 class="titulo-producto">{{ $product->name }}</h3>
                            <p class="entrada">{{ $product->summary }}</p>
                            <div class="acciones">
                                <a class="boton" href="{{ route('productos.show', $product->slug) }}">Ver detalles</a>
                                <a class="boton linea" href="{{ route('demostracion', ['producto' => $product->slug]) }}">Solicitar demostración</a>
                            </div>
                        </div>
                        <x-producto-visual :product="$product" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    <section class="claro bloque">
        <div class="ancho formas">
            <h2 data-ver="sube">Dos formas de tener tu sistema</h2>
            <table class="comparacion" data-ver="sube">
                <colgroup><col><col><col></colgroup>
                <thead><tr><td></td><th scope="col">Por suscripción</th><th scope="col">Hecho a medida</th></tr></thead>
                <tbody>
                    @foreach ([
                        ['Te conviene si', 'Uno de nuestros productos ya resuelve lo que necesitas.', 'Tu empresa trabaja de una forma que un sistema existente no cubre.'],
                        ['Cómo empieza', 'Ves una demostración y eliges un plan.', 'Analizamos tus necesidades y te presentamos una cotización.'],
                        ['Qué hacemos', 'Instalación, hosting, soporte y actualizaciones.', 'Diseño, desarrollo, implementación y mantenimiento.'],
                    ] as [$fila, $suscripcion, $medida])
                        <tr><th scope="row">{{ $fila }}</th><td data-forma="Por suscripción">{{ $suscripcion }}</td><td data-forma="Hecho a medida">{{ $medida }}</td></tr>
                    @endforeach
                </tbody>
                <tfoot><tr><td></td><td><a class="boton" href="{{ route('productos') }}">Ver productos</a></td><td><a class="boton" href="{{ route('cotizacion') }}" data-cotizar>Solicitar cotización</a></td></tr></tfoot>
            </table>
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="bloque">
            <div class="ancho">
                <h2 data-ver="sube">También nos ocupamos de lo que no se ve</h2>
                <div class="servicios">
                    <div class="capas" data-ver="izquierda"><x-capas :categories="$services->pluck('category')->filter()->unique('id')->sortBy('position')" /></div>
                    <div data-ver="derecha">
                        @foreach ($services as $service)
                            <details class="desplegable" name="servicio" data-capa="capa-{{ $service->category?->slug }}" @if ($loop->first) open @endif>
                                <summary>{{ $service->title }}</summary>
                                <div class="suave"><p>{{ $service->description }}</p><a href="{{ route('cotizacion', ['servicio' => $service->slug]) }}" data-cotizar="{{ $service->title }}">Cotizar este servicio</a></div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="ambar bloque" style="overflow:clip">
        <div class="ancho">
            <h2 data-ver="sube">De tu necesidad a un sistema en marcha</h2>
            <ol class="fases">
                <li><h3>Análisis</h3><p class="suave">Entendemos cómo trabajas y qué hay que resolver.</p></li>
                <li><h3>Diseño</h3><p class="suave">Definimos la solución antes de construirla.</p></li>
                <li><h3>Desarrollo</h3><p class="suave">Programamos el sistema y lo probamos.</p></li>
                <li><h3>Implementación</h3><p class="suave">Lo instalamos y lo dejamos listo para usar.</p></li>
                <li><h3>Mantenimiento</h3><p class="suave">Seguimos a cargo cuando ya está funcionando.</p></li>
            </ol>
        </div>
    </section>

    @if ($about)
        <section class="bloque">
            <div class="ancho nosotros">
                <div data-ver="izquierda">
                    <h2>{{ $about->title }}</h2>
                    @if ($foto = $about->mainImage())<img class="imagen" src="{{ $foto->url() }}" alt="{{ $foto->alt }}" width="{{ $foto->width }}" height="{{ $foto->height }}" loading="lazy">@endif
                </div>
                <div data-ver="derecha">
                    <p class="entrada suave">{{ $about->intro }}</p>
                    <ul class="beneficios">
                        <li>Un mismo equipo para el sistema, el hosting y el soporte.</li>
                        <li>Planes según las funciones que necesita cada empresa.</li>
                        <li>Mantenimiento, soporte y actualizaciones después de la entrega.</li>
                    </ul>
                    <a href="{{ route('nosotros') }}">Conocer cómo trabajamos</a>
                </div>
            </div>
        </section>
    @endif

    <x-cierre />
</x-web-layout>
