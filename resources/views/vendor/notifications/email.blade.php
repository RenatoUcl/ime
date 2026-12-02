@component('mail::message')
{{-- Logo del sistema --}}
<div style="text-align: center; margin-bottom: 20px;">
    <img src="{{ asset('assets/img/logo_ime.png') }}" alt="{{ config('app.name') }}" height="80">
</div>

{{-- Saludo --}}
# {{ $greeting ?? 'Hola' }}

{{-- Líneas del mensaje --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Botón de acción --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success', 'error' => $level,
        default => 'primary',
    };
?>
@component('mail::button', ['url' => $actionUrl, 'color' => 'primary'])
{{ $actionText }}
@endcomponent
@endisset

{{-- Líneas finales --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

{{-- Despedida --}}
{{ $salutation ?? 'Saludos' }},<br>
{{ config('app.name') }}

{{-- Subcopy (enlace alternativo) --}}
@isset($actionText)
@slot('subcopy')
@lang(
    "Si tienes problemas para hacer clic en el botón \":actionText\", copia y pega la siguiente URL\n".
    'en tu navegador: [:actionURL](:actionURL)',
    [
        'actionText' => $actionText,
        'actionURL' => $actionUrl,
    ]
)
@endslot
@endisset

{{-- Footer (Pie de página personalizado) --}}
@slot('footer')
@component('mail::footer')
© {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.<br>
Este es un correo automático, por favor no respondas a este mensaje.
@endcomponent
@endslot

@endcomponent