@props(['nombre', 'etiqueta', 'prefijo', 'tipo' => 'text', 'opcional' => false, 'valor' => null, 'max' => 255, 'ancho' => false])
@php($id = "$prefijo-$nombre")
@php($atributos = $attributes->merge(['id' => $id, 'name' => $nombre, 'required' => ! $opcional, 'aria-describedby' => "$id-error", 'aria-invalid' => $errors->has($nombre) ? 'true' : null]))
<div @class(['campo', 'todo' => $ancho])>
    <label for="{{ $id }}">{{ $etiqueta }}@if ($opcional) <span>(opcional)</span>@endif</label>
    @if ($tipo === 'textarea')
        <textarea {{ $atributos }} maxlength="{{ $max }}">{{ old($nombre, $valor) }}</textarea>
    @elseif ($tipo === 'select')
        <select {{ $atributos }}>{{ $slot }}</select>
    @else
        <input type="{{ $tipo }}" value="{{ old($nombre, $valor) }}" maxlength="{{ $max }}" {{ $atributos }}>
    @endif
    <p class="error" id="{{ $id }}-error">{{ $errors->first($nombre) }}</p>
</div>
