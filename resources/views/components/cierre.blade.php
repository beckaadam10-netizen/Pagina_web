@props(['titulo' => 'Cuéntanos qué necesita tu empresa'])
<section class="vino bloque cierre">
    <div class="ancho">
        <h2 data-ver="sube">{{ $titulo }}</h2>
        <div class="acciones">
            <a class="boton" href="{{ route('cotizacion') }}" data-cotizar>Solicitar cotización</a>
            <a class="boton linea" href="{{ route('demostracion') }}">Solicitar demostración</a>
        </div>
    </div>
</section>
