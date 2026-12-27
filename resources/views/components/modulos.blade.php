@props(['product'])
@php($modulos = $product->features->take(4)->values())
@if ($product->mainImage())
    <ul class="beneficios">@foreach ($product->features as $modulo)<li><strong>{{ $modulo->name }}.</strong> {{ $modulo->description }}</li>@endforeach</ul>
@else
    <div class="modulos" role="tablist" aria-label="Módulos de {{ $product->name }}" aria-orientation="vertical" data-pantalla="pantalla-{{ $product->id }}">
        @foreach ($modulos as $i => $modulo)
            <button type="button" role="tab" id="modulo-{{ $modulo->id }}" aria-controls="pantalla-{{ $product->id }}" aria-selected="{{ $i ? 'false' : 'true' }}" @if ($i) tabindex="-1" @endif><strong>{{ $modulo->name }}</strong>{{ $modulo->description }}</button>
        @endforeach
    </div>
@endif
