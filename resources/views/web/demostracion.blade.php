<x-web-layout titulo="Solicitar demostración" descripcion="Solicita una demostración de los sistemas de METALINE.DEV.">
    @php($elegido = old('product_id', $products->firstWhere('slug', (string) request()->string('producto'))?->id ?? ($products->count() === 1 ? $products->first()->id : null)))
    <section class="claro bloque">
        <div class="ancho dos">
            <div><h1 class="titulo-formulario">Solicita una demostración</h1><p class="entrada suave">Déjanos tus datos y coordinamos contigo cuándo mostrarte el sistema.</p></div>
            <div>
                <x-formulario :accion="route('demostracion.guardar')" boton="Solicitar demostración" prefijo="demo">
                    <x-campo prefijo="demo" nombre="product_id" etiqueta="Producto" tipo="select">
                        <option value="">Elige un producto</option>
                        @foreach ($products as $product)<option value="{{ $product->id }}" @selected($elegido == $product->id)>{{ $product->name }}</option>@endforeach
                    </x-campo>
                    <x-campo prefijo="demo" nombre="availability" etiqueta="Cuándo te viene bien" opcional />
                    <x-campo prefijo="demo" nombre="message" etiqueta="Mensaje" tipo="textarea" opcional :max="5000" ancho />
                </x-formulario>
                <p class="nota" style="margin-top:1.25rem">Usaremos tus datos solo para responder a esta solicitud.</p>
            </div>
        </div>
    </section>
</x-web-layout>
