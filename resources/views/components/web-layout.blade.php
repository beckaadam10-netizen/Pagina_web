@props(['titulo' => null, 'descripcion' => 'Desarrollamos y administramos sistemas empresariales, por suscripción o hechos a medida.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo ? $titulo.' | '.config('app.name') : config('app.name') }}</title>
    <meta name="description" content="{{ $descripcion }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-noche text-white antialiased">
    {{ $slot }}
</body>
</html>
