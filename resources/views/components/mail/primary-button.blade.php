@props([
    'url',
    'label',
])
<table role="presentation" cellspacing="0" cellpadding="0" style="margin:24px 0;">
    <tr>
        <td align="center" style="background-color:#081838;border-radius:4px;">
            <a href="{{ $url }}"
               style="display:inline-block;padding:13px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:15px;font-weight:600;color:#FAF9F1;text-decoration:none;">
                {{ $label }}
            </a>
        </td>
    </tr>
</table>
