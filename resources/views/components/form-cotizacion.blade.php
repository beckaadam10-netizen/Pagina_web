@props(['tipo' => null])
<x-formulario :accion="route('cotizacion.guardar')" boton="Solicitar cotización" prefijo="cotizacion">
    <x-campo prefijo="cotizacion" nombre="system_type" etiqueta="Tipo de sistema o servicio" :max="150" :valor="$tipo" />
    <x-campo prefijo="cotizacion" nombre="budget" etiqueta="Presupuesto estimado" opcional :max="100" />
    <x-campo prefijo="cotizacion" nombre="description" etiqueta="¿Qué necesitas resolver?" tipo="textarea" :max="5000" ancho />
    <x-campo prefijo="cotizacion" nombre="additional_info" etiqueta="Información adicional" opcional :max="5000" ancho />
</x-formulario>
