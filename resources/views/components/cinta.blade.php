@php($tipos = ['Inventario', 'Ventas', 'Compras', 'Citas', 'Proyectos', 'Personal', 'Trámites', 'Entregas', 'Producción', 'Reservas', 'Reportes', 'Atención al cliente'])
<div class="cinta" role="img" aria-label="Sistemas a medida para {{ Str::lower(implode(', ', $tipos)) }} y más">
    <div class="cinta-fila">@foreach ([1, 2] as $vuelta)<div>@foreach ($tipos as $tipo)<span>{{ $tipo }}</span>@endforeach</div>@endforeach</div>
</div>
