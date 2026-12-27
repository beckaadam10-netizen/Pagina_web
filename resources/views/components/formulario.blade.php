@props(['accion', 'boton', 'prefijo'])
@if (session('enviado'))
    <div class="aviso" role="status"><strong>Solicitud enviada.</strong><p>{{ session('enviado') }}</p></div>
@else
    <form class="formulario" method="post" action="{{ $accion }}">
        @csrf
        <div class="trampa" aria-hidden="true"><label for="{{ $prefijo }}-website">No completes este campo</label><input id="{{ $prefijo }}-website" name="website" tabindex="-1" autocomplete="off"></div>
        <x-campo :prefijo="$prefijo" nombre="name" etiqueta="Nombre" :max="120" autocomplete="name" />
        <x-campo :prefijo="$prefijo" nombre="company" etiqueta="Empresa" :max="150" autocomplete="organization" />
        <x-campo :prefijo="$prefijo" nombre="email" etiqueta="Correo" tipo="email" autocomplete="email" />
        <x-campo :prefijo="$prefijo" nombre="phone" etiqueta="Teléfono" tipo="tel" :max="30" autocomplete="tel" />
        {{ $slot }}
        <div class="todo">
            <p class="error error-general" role="alert"></p>
            <button class="boton" type="submit">{{ $boton }}</button>
        </div>
    </form>
@endif
