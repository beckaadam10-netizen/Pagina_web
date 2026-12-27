@props(['product', 'activo' => 0])
<div class="laptop" role="img" aria-label="Laptop con {{ $product->mainImage() ? 'una captura' : 'una vista ilustrativa' }} de {{ $product->name }}">
    <div class="tapa"><x-pantalla :product="$product" :activo="$activo" /></div>
    <div class="base"></div>
</div>
