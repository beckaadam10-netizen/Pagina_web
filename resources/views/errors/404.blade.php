{{-- Sin ventana de cotización: una dirección inexistente no tiene sesión y el formulario la necesita. --}}
<x-web-layout titulo="Página no encontrada" :dialogo="false">
    <section class="pagina"><div class="ancho"><h1>Esta página no existe</h1><p class="entrada suave">Puede que la dirección haya cambiado. Desde el inicio llegas a todo lo demás.</p><div class="acciones"><a class="boton" href="{{ route('inicio') }}">Ir al inicio</a><a class="boton linea" href="{{ route('productos') }}">Ver productos</a></div></div></section>
</x-web-layout>
