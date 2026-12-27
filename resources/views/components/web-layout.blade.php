@use('App\Models\Setting')
@props(['titulo' => null, 'descripcion' => 'Desarrollamos y administramos sistemas empresariales, por suscripción o hechos a medida.', 'imagen' => null, 'dialogo' => true])
@php
    $empresa = Setting::read('company_name', config('app.name'));
    $tituloCompleto = $titulo ? "$titulo | $empresa" : $empresa;
    $menu = ['inicio' => 'Inicio', 'nosotros' => 'Nosotros', 'productos' => 'Productos', 'servicios' => 'Servicios', 'planes' => 'Planes', 'contacto' => 'Contacto'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tituloCompleto }}</title>
    <meta name="description" content="{{ $descripcion }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es">
    <meta property="og:site_name" content="{{ $empresa }}">
    <meta property="og:title" content="{{ $tituloCompleto }}">
    <meta property="og:description" content="{{ $descripcion }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($imagen)<meta property="og:image" content="{{ url($imagen) }}">@endif
    <meta name="theme-color" content="#16070B">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="saltar" href="#contenido">Ir al contenido</a>

<header class="cabecera">
    <div class="ancho">
        <a class="marca" href="{{ route('inicio') }}">{{ $empresa }}</a>
        <button class="abrir-menu" type="button" aria-expanded="false" aria-controls="menu">Menú</button>
        <nav class="menu" id="menu" aria-label="Principal">
            @foreach ($menu as $ruta => $nombre)
                <a href="{{ route($ruta) }}" @if (request()->routeIs($ruta, "$ruta.*")) aria-current="page" @endif>{{ $nombre }}</a>
            @endforeach
            <a class="boton" href="{{ route('demostracion') }}">Solicitar demostración</a>
        </nav>
    </div>
</header>

<main id="contenido">{{ $slot }}</main>

<footer class="pie">
    <div class="ancho">
        <div><a class="marca" href="{{ route('inicio') }}">{{ $empresa }}</a><p>{{ Setting::read('company_tagline') }}</p></div>
        <div><h3>Empresa</h3><ul><li><a href="{{ route('nosotros') }}">Nosotros</a></li><li><a href="{{ route('servicios') }}">Servicios</a></li></ul></div>
        <div><h3>Productos</h3><ul><li><a href="{{ route('productos') }}">Catálogo</a></li><li><a href="{{ route('planes') }}">Planes</a></li></ul></div>
        <div><h3>Contacto</h3><ul><li><a href="{{ route('contacto') }}">Escríbenos</a></li><li><a href="{{ route('cotizacion') }}">Solicitar cotización</a></li></ul><x-datos-contacto /></div>
    </div>
</footer>

@unless (! $dialogo || request()->routeIs('cotizacion'))
    <dialog id="cotizacion" class="claro" aria-labelledby="titulo-cotizacion">
        <div class="dialogo-cabeza"><h2 id="titulo-cotizacion">Solicitar cotización</h2><button class="cerrar" type="button">Cerrar</button></div>
        <x-form-cotizacion />
    </dialog>
@endunless
</body>
</html>
