<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('contacto.confirmacion_asunto', locale: $locale) }}</title>
</head>
    <body style="margin:0;padding:0;background-color:#0a1226;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color:#0a1226;padding:24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width:560px;background-color:#16203a;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:40px 32px 24px;background-color:#0f1830;">
                            <svg width="56" height="56" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;">
                                <defs>
                                    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#0052ff"/>
                                        <stop offset="60%" stop-color="#7f00ff"/>
                                        <stop offset="100%" stop-color="#480ca8"/>
                                    </linearGradient>
                                </defs>
                                <g stroke="url(#g)" stroke-width="4" fill="none" stroke-linecap="round">
                                    <path d="M 6 10 L 50 98 L 94 10" stroke-width="6" opacity="0.9"/>
                                    <path d="M 22 26 L 50 82 L 78 26" opacity="0.7"/>
                                    <path d="M 38 42 L 50 66 L 62 42" opacity="0.5"/>
                                </g>
                                <circle cx="50" cy="50" r="2.5" fill="#0052ff"/>
                            </svg>
                            <h1 style="margin:16px 0 0 0;font-size:22px;font-weight:700;color:#f1f5f9;letter-spacing:-0.3px;">
                                Vortinext Labs
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 32px 24px;">
                            <h2 style="margin:0 0 16px;font-size:18px;font-weight:600;color:#f1f5f9;line-height:1.4;">
                                {{ __('contacto.confirmacion_saludo', ['name' => $name], $locale) }}
                            </h2>
                            <p style="margin:0 0 24px;color:#94a3b8;font-size:15px;line-height:1.7;">
                                {{ __('contacto.confirmacion_cuerpo', locale: $locale) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="border-top:1px solid #22304a;padding:20px 0 32px;">
                                        <p style="margin:0;color:#64748b;font-size:13px;line-height:1.6;">
                                            {{ __('contacto.confirmacion_whatsapp', locale: $locale) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
