<x-web-layout titulo="Contacto" descripcion="Escribe a METALINE.DEV para consultar sobre sistemas, planes o servicios.">

    <section class="claro bloque">
        <div class="ancho dos">
            <div><h1 class="titulo-formulario">Escríbenos</h1><p class="entrada suave">Cuéntanos tu consulta y te respondemos al correo o teléfono que nos dejes.</p><x-datos-contacto /></div>
            <div>
                <x-formulario :accion="route('contacto.guardar')" boton="Enviar consulta" prefijo="contacto">
                    <x-campo prefijo="contacto" nombre="subject" etiqueta="Asunto" :max="150" ancho />
                    <x-campo prefijo="contacto" nombre="message" etiqueta="Mensaje" tipo="textarea" :max="5000" ancho />
                </x-formulario>
                <p class="nota" style="margin-top:1.25rem">Usaremos tus datos solo para responder a esta solicitud.</p>
            </div>
        </div>
    </section>
</x-web-layout>
