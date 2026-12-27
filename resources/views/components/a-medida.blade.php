@props(['sistemas', 'titulo' => 'Si tu empresa lo necesita, lo construimos'])
<section class="claro bloque" id="a-medida">
    <div class="ancho">
        <div class="encabezado" data-ver="sube">
            <h2>{{ $titulo }}</h2>
            <p class="entrada suave">Hacemos sistemas a medida de todo tipo y para cualquier rubro. Estos son algunos ejemplos: elige uno o cuéntanos el tuyo.</p>
        </div>
        <div class="mosaico">
            @foreach ($sistemas as $sistema)
                <a class="pieza tono-{{ $sistema['color'] }}" href="{{ route('cotizacion') }}" data-cotizar="{{ $sistema['title'] }}" data-ver="crece" style="--i:{{ $loop->index % 3 }}">
                    <x-escena :tipo="$sistema['scene']" />
                    <div class="pieza-texto"><h3>{{ $sistema['title'] }}</h3><p>{{ $sistema['text'] }}</p></div>
                </a>
            @endforeach
            <a class="pieza pieza-otra" href="{{ route('cotizacion') }}" data-cotizar data-ver="crece">
                <div class="pieza-texto"><h3>¿El tuyo es distinto?</h3><p>Mejor: para eso es a medida. Dinos cómo trabaja tu empresa y diseñamos el sistema desde cero.</p></div>
                <span class="boton">Cuéntanos tu idea</span>
            </a>
        </div>
    </div>
</section>
