@props(['sistemas'])
<div class="laptop" role="img" aria-label="Laptop que muestra ejemplos de sistemas: {{ collect($sistemas)->pluck('title')->join(', ') }}">
    <div class="tapa">
        <div class="viva">
            @foreach ($sistemas as $sistema)
                <div @class(['vista', 'tono-'.$sistema['color'], 'actual' => $loop->first])>
                    <div class="vista-lado"><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="vista-centro"><b>{{ $sistema['title'] }}</b><x-escena :tipo="$sistema['scene']" /></div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="base"></div>
</div>
