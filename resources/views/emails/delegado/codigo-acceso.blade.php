<x-mail::message>
# Hola, {{ $nombreDelegado }}

Has sido registrado como delegado en el sistema **SIES2027** .

Tu código único de acceso es:

<x-mail::panel>
<div style="text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 4px;">
{{ $codigoAcceso }}
</div>
</x-mail::panel>

<x-mail::button :url="route('login')">
Entrar al portal
</x-mail::button>

Si tienes problemas para ingresar, comunícate con el administración.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>
