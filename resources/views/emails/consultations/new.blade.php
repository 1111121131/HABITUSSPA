@php
    $appName = config('app.name', 'Habitus SPA');
    $baseUrl = rtrim(config('app.url') ?: url('/'), '/');
    $ctaUrl = $baseUrl.'/login';
    $logoSource = ($logoCid ?? null) ?: asset('images/Logo_header.png');
    $background = '#ffefdf';
    $primary = '#4d2f10';
    $secondary = '#b3926e';
    $accent = '#ffefdf';
    $muted = '#f2d8c1';
    $textStrong = '#fffaf5';
    $chipBg = 'rgba(255,239,223,0.9)';
    $chipText = '#4d2f10';
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Nueva solicitud de contacto</title>
</head>
<body style="margin:0;padding:0;background-color:{{ $background }};font-family:'Segoe UI','Roboto',Arial,sans-serif;color:{{ $primary }};">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:{{ $background }};padding:30px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background-color:{{ $primary }};border-radius:32px;overflow:hidden;box-shadow:0 25px 60px rgba(77,47,16,0.35);">
                    <tr>
                        <td style="padding:32px 40px 10px 40px;background-color:{{ $primary }};">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td align="left">
                                        <img src="{{ $logoSource }}" width="200" alt="Logo {{ $appName }}" style="display:block;max-width:75%;height:auto;">
                                    </td>
                                    <td align="right" style="font-size:13px;color:{{ $muted }};font-weight:600;text-transform:uppercase;letter-spacing:.08em;">
                                        {{ now()->translatedFormat('d \\d\\e F \\d\\e Y') }}
                                    </td>
                                </tr>
                            </table>

                            <div style="margin-top:22px;">
                                <span style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:rgba(255,239,223,0.25);color:{{ $accent }};font-size:13px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;">Nueva solicitud</span>
                                <h1 style="margin:18px 0 8px 0;font-size:26px;line-height:1.4;color:{{ $textStrong }};font-weight:700;">Has recibido una nueva consulta en {{ $appName }}</h1>
                                <p style="margin:0;font-size:16px;line-height:1.65;color:{{ $muted }};">Revisa los detalles enviados desde la sección de contacto y responde lo antes posible.</p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:18px 40px 36px 40px;background-color:{{ $primary }};">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:separate;border-spacing:0 18px;">
                                <tr>
                                    <td style="background-color:{{ $secondary }};padding:20px;border-radius:24px;">
                                        <table width="100%" role="presentation">
                                            <tr>
                                                <td width="50%" style="font-size:13px;text-transform:uppercase;font-weight:700;color:rgba(77,47,16,0.7);">Nombre completo</td>
                                                <td width="50%" style="font-size:16px;font-weight:700;color:#2c1405;text-align:right;">{{ $consultation->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;text-transform:uppercase;font-weight:700;color:rgba(77,47,16,0.7);padding-top:12px;">Correo</td>
                                                <td style="font-size:16px;font-weight:700;color:#2c1405;text-align:right;padding-top:12px;">
                                                    <a href="mailto:{{ $consultation->email }}" style="color:#2c1405;text-decoration:none;">{{ $consultation->email }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;text-transform:uppercase;font-weight:700;color:rgba(77,47,16,0.7);padding-top:12px;">Teléfono</td>
                                                <td style="font-size:16px;font-weight:700;color:#2c1405;text-align:right;padding-top:12px;">{{ $consultation->phone ?: 'Sin teléfono' }}</td>
                                            </tr>
                                            @php $comuna = $consultation->comuna ?: 'No especificada'; @endphp
                                            <tr>
                                                <td style="font-size:13px;text-transform:uppercase;font-weight:700;color:rgba(77,47,16,0.7);padding-top:12px;">Comuna</td>
                                                <td style="font-size:16px;font-weight:700;color:#2c1405;text-align:right;padding-top:12px;">{{ $comuna }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                @if ($services->isNotEmpty())
                                    <tr>
                                        <td style="background-color:{{ $secondary }};padding:22px 20px;border-radius:24px;">
                                            <p style="margin:0 0 12px 0;font-size:14px;font-weight:800;color:{{ $primary }};text-transform:uppercase;letter-spacing:.05em;">Servicios seleccionados</p>
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                                                <thead>
                                                    <tr>
                                                        <th align="left" style="padding:10px 12px;border-bottom:1px solid rgba(77,47,16,0.18);font-size:12px;letter-spacing:.05em;text-transform:uppercase;color:rgba(77,47,16,0.7);text-align:left;">Servicio</th>
                                                        <th align="left" style="padding:10px 12px;border-bottom:1px solid rgba(77,47,16,0.18);font-size:12px;letter-spacing:.05em;text-transform:uppercase;color:rgba(77,47,16,0.7);text-align:left;">Categoría</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($services as $service)
                                                        <tr>
                                                            <td style="padding:12px 12px;font-size:14px;color:#2c1405;font-weight:700;border-bottom:1px solid rgba(77,47,16,0.08);">
                                                                {{ $service->short_name ?: $service->name }}
                                                            </td>
                                                            <td style="padding:12px 12px;font-size:13px;color:#2c1405;border-bottom:1px solid rgba(77,47,16,0.08);">
                                                                {{ $service->category_label }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="background-color:{{ $secondary }};padding:22px 20px;border-radius:24px;">
                                        <p style="margin:0 0 10px 0;font-size:14px;font-weight:800;color:{{ $primary }};text-transform:uppercase;letter-spacing:.05em;">Mensaje</p>
                                        <div style="color:#2d1707;font-size:15px;line-height:1.7;">
                                            {!! nl2br(e($consultation->message)) !!}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $ctaUrl }}" style="display:inline-block;padding:16px 38px;border-radius:999px;background-color:{{ $accent }};color:{{ $primary }};font-weight:800;font-size:15px;text-decoration:none;letter-spacing:.04em;box-shadow:0 16px 30px rgba(77,47,16,0.25);border:2px solid rgba(77,47,16,0.12);">
                                            Ver detalle en el sitio
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:26px 40px;background-color:#3c240c;border-top:1px solid rgba(255,255,255,0.08);">
                            <p style="margin:0;font-size:13px;color:rgba(255,239,223,0.82);line-height:1.6;">
                                Este correo fue generado automáticamente por {{ $appName }}. Si recibes múltiples solicitudes, considera responder desde el panel para mantener un registro.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
