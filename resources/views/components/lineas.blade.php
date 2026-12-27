{{-- Líneas de la marca, en movimiento. Decorativas. --}}
<svg class="lineas" viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true" fill="none">
    @foreach (['rubi', 'coral', 'ambar', 'turquesa', 'violeta'] as $i => $color)
        @php($y = 330 + $i * 34)
        <path style="--i:{{ $i }};stroke:var(--color-{{ $color }})" pathLength="1" d="M-40 {{ $y + 150 }}C260 {{ $y + 170 }} 420 {{ $y - 40 }} 720 {{ $y - 30 }}S1130 {{ $y - 330 }} 1480 {{ $y - 300 }}"/>
    @endforeach
</svg>
