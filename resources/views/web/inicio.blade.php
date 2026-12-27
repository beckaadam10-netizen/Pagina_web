<x-web-layout :titulo="$page->seo_title" :descripcion="$page->seo_description">
    @php($destacado = $products->first())
    <section class="portada">
        <div class="ancho">
            <div class="portada-texto">
                <h1>{{ $page->title }}</h1>
                <p class="entrada suave">{{ $page->intro }}</p>
                <div class="acciones">
                    <a class="boton" href="{{ route('productos') }}">Conocer nuestros productos</a>
                    <a class="boton linea" href="{{ route('cotizacion') }}" data-cotizar>Solicitar cotización</a>
                </div>
            </div>
            @if ($destacado)<x-laptop :product="$destacado" />@endif
        </div>
        <div class="suelo"></div>
        @if ($destacado && ! $destacado->mainImage())<p class="ancho nota-imagen">Vista ilustrativa de {{ $destacado->name }}.</p>@endif
    </section>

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

    @foreach ($products as $product)
        <section class="vino bloque">
            <div class="ancho producto">
                <div class="producto-texto" data-ver="izquierda">
                    <h2>{{ $product->name }}</h2>
                    <p class="entrada">{{ $product->summary }}</p>
                    <x-modulos :product="$product" />
                    <div class="acciones">
                        <a class="boton" href="{{ route('productos.show', $product->slug) }}">Ver detalles</a>
                        <a class="boton linea" href="{{ route('demostracion', ['producto' => $product->slug]) }}">Solicitar demostración</a>
                    </div>
                </div>
                <x-producto-visual :product="$product" />
            </div>
        </section>
    @endforeach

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

    <section class="claro bloque" style="overflow:clip">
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
