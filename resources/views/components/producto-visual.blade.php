@props(['product'])
<figure data-ver="derecha">
    <div class="marco"><x-pantalla :product="$product" id="pantalla-{{ $product->id }}" role="{{ $product->mainImage() ? 'img' : 'tabpanel' }}" /></div>
    @unless ($product->mainImage())<figcaption class="nota-imagen">Vista ilustrativa.</figcaption>@endunless
</figure>
