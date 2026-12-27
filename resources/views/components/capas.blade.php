@props(['categories'])
@php($categories = $categories->values())
@php($alto = 180 + max($categories->count() - 1, 0) * 80)
<svg viewBox="0 0 620 {{ $alto }}" role="img" aria-label="Capas que sostienen un sistema: {{ $categories->pluck('name')->join(', ') }}">
    @foreach ($categories->reverse() as $i => $category)
        @php($y = 30 + $i * 80)
        <g @class(['capa', 'activa' => $i === 0]) style="--c:var(--color-{{ ['coral', 'ambar', 'turquesa', 'violeta'][$i % 4] }})" id="capa-{{ $category->slug }}">
            <path d="M190 {{ $y }} 350 {{ $y + 60 }} 350 {{ $y + 76 }} 190 {{ $y + 136 }} 30 {{ $y + 76 }} 30 {{ $y + 60 }}Z"/>
            <path d="M190 {{ $y }} 350 {{ $y + 60 }} 190 {{ $y + 120 }} 30 {{ $y + 60 }}Z"/>
            <text x="372" y="{{ $y + 73 }}">{{ $category->name }}</text>
        </g>
    @endforeach
</svg>
