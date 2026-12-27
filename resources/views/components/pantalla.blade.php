@props(['product', 'activo' => 0])
{{-- Con imagen principal muestra la captura real; sin ella, una vista ilustrativa sin datos. --}}
@php($modulos = $product->features->take(4)->values())
@if ($imagen = $product->mainImage())
    <div {{ $attributes->class('pantalla') }}><img src="{{ $imagen->url() }}" alt="{{ $imagen->alt }}" width="{{ $imagen->width }}" height="{{ $imagen->height }}"></div>
@else
    <div {{ $attributes->class('pantalla') }} data-variante="{{ $activo + 1 }}">
        <div class="p-lado" aria-hidden="true"><b>{{ $product->name }}</b>@foreach ($modulos as $i => $modulo)<span @class(['activo' => $i === $activo])>{{ $modulo->name }}</span>@endforeach</div>
        <div class="p-centro"><div class="p-titulo">{{ $modulos[$activo]->name ?? $product->name }}</div>
            <div class="p-filas" aria-hidden="true">@foreach ([85, 55, 70, 35, 92, 48] as $ancho)<i><u></u><s style="--w:{{ $ancho }}%"></s></i>@endforeach</div>
        </div>
    </div>
@endif
