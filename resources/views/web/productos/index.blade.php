<x-web-layout titulo="Productos" descripcion="Sistemas empresariales listos para usar por suscripción, con hosting, soporte y actualizaciones.">
    <section class="pagina">
        <div class="ancho"><h1>Sistemas listos para usar</h1><p class="entrada suave">Los usas por suscripción. Nosotros nos ocupamos de la instalación, el hosting, el soporte y las actualizaciones.</p></div>
    </section>
    <div class="suelo"></div>
    @forelse ($products as $product)
        <section @class(['bloque', 'vino' => $loop->odd])>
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
    @empty
        <section class="bloque"><p class="ancho entrada">Todavía no hay productos publicados. Cuéntanos qué necesitas y te proponemos una solución.</p></section>
    @endforelse
    <section class="claro bloque">
        <div class="ancho dos">
            <div><h2>¿Ninguno encaja con tu empresa?</h2></div>
            <div><p class="entrada">Lo construimos a tu medida. Cuéntanos cómo trabajas y te presentamos una cotización.</p><div class="acciones" style="margin-top:1.75rem"><a class="boton" href="{{ route('cotizacion') }}" data-cotizar>Solicitar cotización</a></div></div>
        </div>
    </section>
</x-web-layout>
