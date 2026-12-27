@use('App\Models\Setting')
{{-- Solo aparece cuando contact_visible está activado en la configuración. --}}
@if (Setting::read('contact_visible') === '1')
    <ul class="datos-contacto">
        @if ($correo = Setting::read('contact_email'))<li><a href="mailto:{{ $correo }}">{{ $correo }}</a></li>@endif
        @if ($telefono = Setting::read('contact_phone'))<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $telefono) }}">{{ $telefono }}</a></li>@endif
    </ul>
@endif
