<x-web-layout titulo="Planes" descripcion="Planes por suscripción de los sistemas de METALINE.DEV, con hosting, soporte y actualizaciones.">
    <section class="pagina con-lineas"><x-lineas />
        <div class="ancho"><h1>Paga por lo que tu empresa usa</h1><p class="entrada suave">Cada producto tiene planes según las funciones y la cantidad de usuarios que necesitas.</p></div>
    </section>
    <div class="suelo"></div>
    <section class="claro bloque">
        <div class="ancho">
            @forelse ($products as $product)
                <div class="grupo">
                    <h2>{{ $product->name }}</h2>
                    <x-tabla-planes :product="$product" />
                    <div class="acciones" style="margin-top:2rem"><a class="boton" href="{{ route('demostracion', ['producto' => $product->slug]) }}">Consultar planes</a><a class="boton" href="{{ route('productos.show', $product->slug) }}">Ver el producto</a></div>
                </div>
            @empty
                <p class="entrada">Todavía no hay productos publicados.</p>
            @endforelse
        </div>
    </section>
    <x-cierre titulo="¿Necesitas algo distinto a un plan?" />
</x-web-layout>
