@php
    $appName = config('app.name', 'HABITUS SPA');
    $background = '#fcf4ec';
    $primary = '#3e230f';
    $muted = '#8a6745';
    $cardBg = '#fff';
    $accent = '#d6b28d';
    $logoSource = ($logoCid ?? null) ?: asset('images/Logo_header.png');
    $services = $consultation->relationLoaded('services') ? $consultation->services : collect();
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $appName }} - Respuesta a tu consulta</title>
</head>
<body style="margin:0;padding:0;background-color:{{ $background }};font-family:'Segoe UI','Roboto',Arial,sans-serif;color:{{ $primary }};">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:{{ $background }};padding:30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background-color:{{ $cardBg }};border-radius:32px;overflow:hidden;box-shadow:0 20px 40px rgba(62,35,15,0.1);">
                    <tr>
                        <td style="padding:32px 36px 10px 36px;background-color:{{ $primary }};">
                            <table width="100%" role="presentation">
                                <tr>
                                    <td>
                                        <img src="{{ $logoSource }}" alt="Logo {{ $appName }}" width="190" style="display:block;max-width:80%;height:auto;">
                                    </td>
                                    <td align="right" style="font-size:13px;color:rgba(255,255,255,0.7);text-transform:uppercase;letter-spacing:.08em;font-weight:600;">
                                        {{ now()->setTimezone('America/Santiago')->translatedFormat('d \\d\\e F \\d\\e Y') }}
                                    </td>
                                </tr>
                            </table>
                            <div style="margin-top:20px;">
                                <p style="margin:0;font-size:15px;color:rgba(255,255,255,0.85);">Hemos respondido a tu consulta con la siguiente información:</p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 36px 16px 36px;">
                            <p style="margin:0 0 18px 0;font-size:15px;line-height:1.7;color:{{ $primary }};">
                                {!! nl2br(e($body)) !!}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 36px 32px 36px;">
                            <table width="100%" role="presentation" style="border:1px solid rgba(62,35,15,0.1);border-radius:24px;overflow:hidden;">
                                <tr>
                                    <td style="padding:22px;background-color:rgba(214,178,141,0.15);">
                                        <h3 style="margin:0 0 14px 0;font-size:16px;color:{{ $primary }};">Datos de tu solicitud</h3>
                                        <p style="margin:0;font-size:14px;line-height:1.6;color:{{ $muted }};">
                                            <strong>Nombre:</strong> {{ $consultation->name }}<br>
                                            <strong>Correo:</strong> {{ $consultation->email }}<br>
                                            <strong>Teléfono:</strong> {{ $consultation->phone ?: 'No indicado' }}<br>
                                            <strong>Comuna:</strong> {{ $consultation->comuna ?: 'No indicada' }}
                                        </p>
                                        @if ($services && $services->isNotEmpty())
                                            <p style="margin:14px 0 0 0;font-size:14px;line-height:1.6;color:{{ $muted }};">
                                                <strong>Servicios solicitados:</strong><br>
                                                @foreach ($services as $service)
                                                    <span style="display:inline-block;margin:6px 6px 0 0;padding:6px 12px;border-radius:999px;background-color:rgba(62,35,15,0.08);font-size:13px;color:{{ $primary }};">
                                                        {{ $service->name }}
                                                    </span>
                                                @endforeach
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 36px;background-color:#f5e6d7;border-top:1px solid rgba(62,35,15,0.08);">
                            <p style="margin:0;font-size:12px;color:{{ $primary }};opacity:0.7;line-height:1.5;">
                                Este correo fue enviado por el equipo de {{ $appName }} para dar seguimiento a tu consulta. Si necesitas actualizar la información, responde directamente a este mensaje.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
