@props(['tipo'])
{{-- Dibujos animados, sin cifras ni datos: son ejemplos de lo que se puede construir. --}}
<svg {{ $attributes->class('escena') }} viewBox="0 0 320 180" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round">
@switch($tipo)
    @case('inventario')
        <path d="M30 92H290M30 160H290" stroke="currentColor" stroke-width="6"/>
        @foreach ([[44, 46, 42], [94, 34, 54], [156, 52, 36], [214, 40, 48], [50, 112, 44], [112, 104, 52], [180, 116, 40], [236, 108, 48]] as $i => [$x, $y, $l])
            <g class="cae" style="--i:{{ $i }}"><rect x="{{ $x }}" y="{{ $y }}" width="{{ $l }}" height="{{ ($y < 92 ? 89 : 157) - $y }}" rx="4" fill="currentColor" fill-opacity="{{ $i % 2 ? '.45' : '.85' }}"/></g>
        @endforeach
        @break
    @case('citas')
        <rect x="46" y="18" width="228" height="148" rx="10" stroke="currentColor" stroke-width="5"/><path d="M46 50H274M96 8V28M224 8V28" stroke="currentColor" stroke-width="5"/>
        @foreach (range(0, 14) as $i)<rect x="{{ 62 + ($i % 5) * 40 }}" y="{{ 62 + intdiv($i, 5) * 33 }}" width="30" height="24" rx="4" fill="currentColor" fill-opacity=".25"/>@endforeach
        @foreach ([1, 3, 7, 10, 14] as $n => $i)<rect class="enciende" style="--i:{{ $n * 2 }}" x="{{ 62 + ($i % 5) * 40 }}" y="{{ 62 + intdiv($i, 5) * 33 }}" width="30" height="24" rx="4" fill="currentColor"/>@endforeach
        @break
    @case('ventas')
        <path d="M30 162H290" stroke="currentColor" stroke-width="5"/>
        @foreach ([48, 70, 58, 92, 80, 118] as $i => $h)<rect class="crece" style="--i:{{ $i }}" x="{{ 44 + $i * 40 }}" y="{{ 158 - $h }}" width="26" height="{{ $h }}" rx="4" fill="currentColor" fill-opacity=".45"/>@endforeach
        <path class="traza" pathLength="1" d="M56 96 97 74 137 84 177 50 217 58 258 22" stroke="currentColor" stroke-width="6"/>
        @break
    @case('personal')
        <path class="traza" pathLength="1" d="M160 52V92M70 122V92H250V122M160 92V122" stroke="currentColor" stroke-width="5"/>
        @foreach ([[160, 34], [70, 138], [160, 138], [250, 138]] as $i => [$x, $y])<g class="late" style="--i:{{ $i * 2 }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="24" fill="currentColor"/><circle cx="{{ $x }}" cy="{{ $y - 6 }}" r="7" fill="var(--tono)"/><path d="M{{ $x - 12 }} {{ $y + 13 }}a12 10 0 0 1 24 0Z" fill="var(--tono)"/></g>@endforeach
        @break
    @case('rutas')
        <path d="M40 140C90 140 80 50 140 50S190 130 230 120 260 50 284 40" stroke="currentColor" stroke-opacity=".4" stroke-width="6" stroke-dasharray="2 14"/>
        <path class="traza" pathLength="1" d="M40 140C90 140 80 50 140 50S190 130 230 120 260 50 284 40" stroke="currentColor" stroke-width="6"/>
        @foreach ([[40, 140], [140, 50], [284, 40]] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="12" fill="var(--tono)" stroke="currentColor" stroke-width="5"/>@endforeach
        <circle class="viaja" r="9" fill="currentColor"/>
        @break
    @default
        @foreach ([[30, 18, 170, 0], [120, 72, 170, 1], [30, 126, 130, 0]] as $i => [$x, $y, $w, $lleno])<g class="habla" style="--i:{{ $i * 3 }}"><rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="42" rx="21" fill="currentColor" fill-opacity="{{ $lleno ? 1 : '.4' }}"/><path d="M{{ $x + 24 }} {{ $y + 21 }}H{{ $x + $w - 34 }}" stroke="{{ $lleno ? 'var(--tono)' : 'currentColor' }}" stroke-width="6"/></g>@endforeach
@endswitch
</svg>
