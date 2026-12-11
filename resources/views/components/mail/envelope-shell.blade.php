@props([
    'preheader' => '',
    'heading',
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background-color:#FAF8F4;color:#1D1B1A;font-family:Georgia,'Times New Roman',serif;">
    @if ($preheader !== '')
        <div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $preheader }}</div>
    @endif
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF8F4;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:580px;background-color:#FCFBF8;border:1px solid #DDD9C8;border-radius:4px;">
                    <tr>
                        <td style="padding:26px 32px 18px 32px;border-bottom:1px solid #E2E1D8;">
                            <h1 style="margin:0;font-size:24px;line-height:1.3;font-weight:normal;color:#0B192F;">
                                {{ $heading }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px 28px 32px;font-size:16px;line-height:1.65;color:#1D1B1A;">
                            {{ $slot }}
                        </td>
                    </tr>
                    @isset($footer)
                        <tr>
                            <td style="padding:18px 32px 24px 32px;background-color:#FAF9F1;border-top:1px solid #E2E1D8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:13px;line-height:1.5;color:#5E5E56;">
                                {{ $footer }}
                            </td>
                        </tr>
                    @endisset
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
