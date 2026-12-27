<x-web-layout :titulo="$product->seo_title ?: $product->name" :descripcion="$product->seo_description ?: $product->summary" :imagen="$product->mainImage()?->url()">
    @php($demo = route('demostracion', ['producto' => $product->slug]))
    <nav class="ancho migas" aria-label="Ruta"><a href="{{ route('productos') }}">Productos</a> / {{ $product->name }}</nav>
    <section class="portada">
        <div class="ancho">
            <div class="portada-texto">
                <h1>{{ $product->name }}</h1>
                <p class="entrada suave">{{ $product->description ?: $product->summary }}</p>
                <div class="acciones"><a class="boton" href="{{ $demo }}">Solicitar demostración</a><a class="boton linea" href="#planes">Ver planes</a></div>
            </div>
            <x-laptop :product="$product" :activo="max(min($product->features->count(), 4) - 1, 0)" />
        </div>
        <div class="suelo"></div>
        @unless ($product->mainImage())<p class="ancho nota-imagen">Vista ilustrativa.</p>@endunless
    </section>

    @if ($product->features->isNotEmpty())
        <section class="vino bloque">
            <div class="ancho producto">
                <div class="producto-texto" data-ver="izquierda">
                    <h2>{{ $product->problem_title ?: 'Qué puedes hacer' }}</h2>
                    @if ($product->problem)<p class="entrada">{{ $product->problem }}</p>@endif
                    <x-modulos :product="$product" />
                </div>
                <x-producto-visual :product="$product" />
            </div>
        </section>
    @endif

    @if ($product->benefits)
        <section class="bloque"><div class="ancho dos"><div><h2>Qué ganas</h2></div><ul class="beneficios">@foreach ($product->benefits as $benefit)<li>{{ $benefit }}</li>@endforeach</ul></div></section>
    @endif

    @if (($capturas = $product->mediaByRole('gallery'))->isNotEmpty())
        <section class="bloque"><div class="ancho"><h2 data-ver="sube">Míralo por dentro</h2><div class="capturas" data-ver="sube">@foreach ($capturas as $captura)<img src="{{ $captura->url() }}" alt="{{ $captura->alt }}" width="{{ $captura->width }}" height="{{ $captura->height }}" loading="lazy">@endforeach</div></div></section>
    @endif

    <section class="claro bloque" id="planes">
        <div class="ancho grid gap-8 justify-items-start">
            <h2 data-ver="sube">Planes por suscripción</h2>
            <x-tabla-planes :product="$product" />
            <a class="boton" href="{{ $demo }}">Consultar planes</a>
        </div>
    </section>

    @if ($product->faqs->isNotEmpty())
        <section class="bloque">
            <div class="ancho dos">
                <div><h2>Preguntas frecuentes</h2></div>
                <div>@foreach ($product->faqs as $faq)<details class="desplegable" name="pregunta" @if ($loop->first) open @endif><summary>{{ $faq->question }}</summary><div class="suave"><p>{{ $faq->answer }}</p></div></details>@endforeach</div>
            </div>
        </section>
    @endif

    <x-cierre titulo="Míralo funcionando antes de decidir" />
</x-web-layout>
