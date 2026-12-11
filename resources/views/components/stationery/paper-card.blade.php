@props([
    'theme',
    'variant' => 'hero',
    'positionStyle' => '',
    'clickExpr' => null,
])

@php
    $themeId = $theme instanceof \App\Enums\PaperTheme ? $theme->value : (string) $theme;
    $resolvedTheme = \App\Enums\PaperTheme::fromQuery($themeId);
    $label = $resolvedTheme->label();
@endphp

@if ($variant === 'hero')
    @if ($themeId === 'midnight-ink')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card"
            style="{{ $positionStyle }} background:#243547; border:0; z-index:10;"
            aria-label="Preview {{ $label }} stationery"
        >
            <span style="position:absolute; inset:0.75cqi; border:1px solid rgba(198,180,134,0.62); pointer-events:none;">
                <span class="df-midnight-corner" style="top:-1px; left:-1px; border-width:0 1px 1px 0; border-bottom-right-radius:999px;"></span>
                <span class="df-midnight-corner" style="top:-1px; right:-1px; border-width:0 0 1px 1px; border-bottom-left-radius:999px;"></span>
                <span class="df-midnight-corner" style="bottom:-1px; left:-1px; border-width:1px 1px 0 0; border-top-right-radius:999px;"></span>
                <span class="df-midnight-corner" style="bottom:-1px; right:-1px; border-width:1px 0 0 1px; border-top-left-radius:999px;"></span>
            </span>
            <span style="position:absolute; inset:1.12cqi; border:1px solid rgba(198,180,134,0.28); pointer-events:none;"></span>
            <span style="position:absolute; left:8%; right:8%; top:38.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.03em; line-height:1.15; color:#F2F4F4; font-weight:400;">{{ $label }}</span>
            <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#848EA1;">SAMPLE PREVIEW</span>
        </button>
    @elseif ($themeId === 'classic-ivory')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card"
            style="{{ $positionStyle }} background:#F6F5E6; border:1px solid #DFDCCD; z-index:10;"
            aria-label="Preview {{ $label }} stationery"
        >
            <span style="position:absolute; inset:0.67cqi; border:1px solid rgba(196,190,174,0.58); border-radius:4px; pointer-events:none;"></span>
            <img
                src="/assets/plates/wax-seal-crimson.png"
                alt=""
                aria-hidden="true"
                style="position:absolute; left:50%; top:10.6%; transform:translateX(-50%); width:4.66cqi; height:4.66cqi; object-fit:contain; pointer-events:none;"
            >
            <span style="position:absolute; left:8%; right:8%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#1E2A38; font-weight:400;">{{ $label }}</span>
            <span style="position:absolute; left:8%; right:8%; top:55.2%; font-family:'Caveat', Georgia, cursive; font-size:1.68cqi; font-weight:500; letter-spacing:-0.01em; line-height:1.2; color:#232C36;">To me on my 30th birthday</span>
            <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#928F84;">SAMPLE PREVIEW</span>
        </button>
    @elseif ($themeId === 'botanical-sage')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card"
            style="{{ $positionStyle }} background:#D7DCCC; border:0; z-index:10;"
            aria-label="Preview {{ $label }} stationery"
        >
            <img
                src="/assets/plates/sage-botanical-frame.png"
                alt=""
                aria-hidden="true"
                style="position:absolute; inset:2px; width:calc(100% - 4px); height:calc(100% - 4px); object-fit:cover; border-radius:6px; pointer-events:none;"
            >
            <img
                src="/assets/plates/wax-seal-olive.png"
                alt=""
                aria-hidden="true"
                style="position:absolute; left:50%; top:10.6%; transform:translateX(-50%); width:4.66cqi; height:4.66cqi; object-fit:contain; pointer-events:none; z-index:2;"
            >
            <span style="position:absolute; left:8%; right:8%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#1F2D1D; font-weight:400; z-index:3;">{{ $label }}</span>
            <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#6E7567; z-index:3;">SAMPLE PREVIEW</span>
        </button>
    @else
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card"
            style="{{ $positionStyle }} background:#F1E5D1; border:1px solid #CBB99B; box-shadow:inset 0 0 18px rgba(176,154,118,0.22), 0 6px 18px rgba(15,24,38,0.08); z-index:10;"
            aria-label="Preview {{ $label }} stationery"
        >
            <span style="position:absolute; inset:0.55cqi; border:1px solid rgba(174,156,128,0.72); border-radius:3px; pointer-events:none;"></span>
            <span style="position:absolute; inset:0.85cqi; border:1px solid rgba(186,170,145,0.45); border-radius:2px; pointer-events:none;"></span>
            <span style="position:absolute; left:51%; top:14%; height:21%; width:1px; background:rgba(166,149,124,0.52); pointer-events:none;"></span>
            <span style="position:absolute; left:51%; top:58%; height:20%; width:1px; background:rgba(166,149,124,0.52); pointer-events:none;"></span>
            <span style="position:absolute; left:56%; right:9%; top:62%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
            <span style="position:absolute; left:56%; right:9%; top:71%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
            <span style="position:absolute; left:56%; right:9%; top:80%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
            <img
                src="/assets/plates/postcard-stamp.png"
                alt=""
                aria-hidden="true"
                style="position:absolute; right:3.8%; top:10%; width:7.82cqi; height:4.66cqi; object-fit:contain; pointer-events:none; z-index:2;"
            >
            <span style="position:absolute; left:6%; right:6%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#27271D; font-weight:400; z-index:3;">{{ $label }}</span>
            <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#867D6B; z-index:3;">SAMPLE PREVIEW</span>
        </button>
    @endif
@else
    {{-- Compact mobile stationery card preserving exact four-stock fidelity --}}
    @if ($themeId === 'midnight-ink')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card-compact h-32 bg-[#243547] p-3 flex flex-col items-center justify-center"
            aria-label="Preview {{ $label }} stationery"
        >
            <span class="pointer-events-none absolute inset-1.5 border border-[#C7B27B]/55 rounded-sm"></span>
            <span class="relative z-10 font-serif text-lg text-[#F2F4F4]">{{ $label }}</span>
            <span class="relative z-10 mt-2 text-[9.5px] tracking-[0.1em] uppercase text-[#9BA5B4]">Sample preview</span>
        </button>
    @elseif ($themeId === 'classic-ivory')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card-compact h-32 bg-[#F6F5E6] border border-[#DDD9C8] p-3 flex flex-col items-center justify-center"
            aria-label="Preview {{ $label }} stationery"
        >
            <span class="pointer-events-none absolute inset-1.5 border border-[#C4BEAE]/55 rounded"></span>
            <img src="/assets/plates/wax-seal-crimson.png" alt="" aria-hidden="true" class="relative z-10 w-7 h-7 object-contain">
            <span class="relative z-10 font-serif text-lg text-[#1C2634] mt-1">{{ $label }}</span>
            <span class="relative z-10 text-[9.5px] tracking-[0.1em] uppercase text-[#8C897E]">Sample preview</span>
        </button>
    @elseif ($themeId === 'botanical-sage')
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card-compact h-32 bg-[#D7DCCC] border border-[#B0BCAA] p-3 flex flex-col items-center justify-center"
            aria-label="Preview {{ $label }} stationery"
        >
            <img src="/assets/plates/sage-botanical-frame.png" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0.5 w-[calc(100%-4px)] h-[calc(100%-4px)] object-cover rounded-md opacity-70">
            <img src="/assets/plates/wax-seal-olive.png" alt="" aria-hidden="true" class="relative z-10 w-7 h-7 object-contain">
            <span class="relative z-10 font-serif text-lg text-[#1F2D1D] mt-1">{{ $label }}</span>
            <span class="relative z-10 text-[9.5px] tracking-[0.1em] uppercase text-[#5C6555]">Sample preview</span>
        </button>
    @else
        <button
            type="button"
            @if ($clickExpr) @click="{{ $clickExpr }}" @endif
            class="df-paper-card-compact h-32 bg-[#F1E5D1] border border-[#C5B69C] p-3 flex flex-col items-center justify-center"
            style="box-shadow:inset 0 0 14px rgba(176,154,118,0.22), 0 6px 18px rgba(15,24,38,0.08);"
            aria-label="Preview {{ $label }} stationery"
        >
            <span class="pointer-events-none absolute inset-1.5 border border-[#AE9C80]/65 rounded-xs"></span>
            <img src="/assets/plates/postcard-stamp.png" alt="" aria-hidden="true" class="pointer-events-none absolute top-2 right-2 w-11 h-7 object-contain opacity-90">
            <span class="relative z-10 font-serif text-lg text-[#27271D] mt-2">{{ $label }}</span>
            <span class="relative z-10 mt-1.5 text-[9.5px] tracking-[0.1em] uppercase text-[#7D7262]">Sample preview</span>
        </button>
    @endif
@endif
