@props(['product'])
@if ($product->plans->isEmpty())
    <p class="entrada">Dinos cuántas personas usarán {{ $product->name }} y qué necesitas, y te informamos del plan y su precio.</p>
@else
    <div class="rodillo" tabindex="0" role="region" aria-label="Planes de {{ $product->name }}">
        <table class="planes">
            <thead><tr><td></td>@foreach ($product->plans as $plan)<th scope="col">{{ $plan->name }}</th>@endforeach</tr></thead>
            <tbody>
                @if ($product->plans->contains(fn ($p) => filled($p->description)))<tr><th scope="row">Para quién</th>@foreach ($product->plans as $plan)<td>{{ $plan->description }}</td>@endforeach</tr>@endif
                <tr><th scope="row">Precio mensual</th>@foreach ($product->plans as $plan)<td>{{ $plan->formattedPrice('monthly') }}</td>@endforeach</tr>
                <tr><th scope="row">Precio anual</th>@foreach ($product->plans as $plan)<td>{{ $plan->formattedPrice('yearly') }}</td>@endforeach</tr>
                <tr><th scope="row">Usuarios</th>@foreach ($product->plans as $plan)<td>{{ $plan->max_users ? 'Hasta '.$plan->max_users : 'Consultar' }}</td>@endforeach</tr>
                @foreach ($product->features as $feature)
                    <tr><th scope="row">{{ $feature->name }}</th>@foreach ($product->plans as $plan)@php($incluida = $plan->features->firstWhere('id', $feature->id))<td>{{ $incluida ? ($incluida->pivot->limit_text ?: 'Incluido') : 'No incluido' }}</td>@endforeach</tr>
                @endforeach
                @foreach ($product->plans->flatMap(fn ($p) => array_keys($p->limits ?? []))->unique() as $limite)
                    <tr><th scope="row">{{ $limite }}</th>@foreach ($product->plans as $plan)<td>{{ $plan->limits[$limite] ?? 'Consultar' }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
