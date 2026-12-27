<x-web-layout :titulo="$page->seo_title" :descripcion="$page->seo_description">
    <section class="pagina con-lineas"><x-lineas />
        <div class="ancho"><h1>{{ $page->title }}</h1><p class="entrada suave">{{ $page->intro }}</p></div>
    </section>
    <div class="suelo"></div>
    @if ($foto = $page->mainImage())
        <section class="bloque"><div class="ancho"><img class="imagen" src="{{ $foto->url() }}" alt="{{ $foto->alt }}" width="{{ $foto->width }}" height="{{ $foto->height }}"></div></section>
    @endif
    <section class="claro bloque">
        <div class="ancho secciones">
            @foreach ($page->sections ?? [] as $section)
                <div data-ver="sube"><h2>{{ $section['title'] }}</h2><p class="suave">{{ $section['text'] }}</p></div>
            @endforeach
        </div>
    </section>
    <x-cierre />
</x-web-layout>
