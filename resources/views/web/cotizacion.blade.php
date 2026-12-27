<x-web-layout titulo="Solicitar cotización" descripcion="Solicita una cotización para un sistema a medida o un servicio de METALINE.DEV.">

    <section class="claro bloque">
        <div class="ancho dos">
            <div><h1 class="titulo-formulario">Solicita una cotización</h1><p class="entrada suave">Cuéntanos qué necesita tu empresa. Con eso preparamos la primera conversación.</p></div>
            <div>
                <x-form-cotizacion :tipo="$servicio" />
                <p class="nota" style="margin-top:1.25rem">Usaremos tus datos solo para responder a esta solicitud.</p>
            </div>
        </div>
    </section>
</x-web-layout>
