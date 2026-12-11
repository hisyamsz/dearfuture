@props([
    'themeExpr' => "'classic-ivory'",
    'title' => null,
    'titleExpr' => null,
    'meta' => null,
    'metaExpr' => null,
    'headingTag' => 'h2',
    'variant' => 'reading',
])

@php
    $paddingClasses = match ($variant) {
        'preview' => 'p-7 sm:p-9 min-h-[460px] flex flex-col justify-between shadow-[0_14px_38px_rgba(14,25,44,0.10)]',
        'sample' => 'p-8 sm:p-12 shadow-[0_14px_38px_rgba(14,25,44,0.09)]',
        default => 'df-letter-sheet p-8 sm:p-14 shadow-[0_18px_46px_rgba(14,25,44,0.10)]',
    };

    $headingClasses = match ($variant) {
        'preview' => 'font-serif text-2xl leading-snug',
        'sample' => 'font-serif text-2xl sm:text-3xl leading-snug',
        default => 'font-serif text-3xl sm:text-4xl leading-snug',
    };

    $headerPad = $variant === 'preview' ? 'pb-4' : ($variant === 'sample' ? 'pb-6' : 'pb-7');
    $sealSize = $variant === 'preview' ? 'w-12 h-12' : 'w-14 h-14';
    $stampSize = $variant === 'preview' ? 'w-24 h-14' : 'w-28 h-16';
@endphp

<article
    {{ $attributes->merge(['class' => "rounded-xl transition-all duration-300 relative overflow-hidden {$paddingClasses}"]) }}
    :class="{
        'bg-[#F6F5E6] text-[#1C2634] border border-[#DDD9C8]': {{ $themeExpr }} === 'classic-ivory',
        'bg-[#243547] text-[#F2F4F4] border border-[#3E5369]': {{ $themeExpr }} === 'midnight-ink',
        'bg-[#D7DCCC] text-[#1F2D1D] border border-[#B0BCAA]': {{ $themeExpr }} === 'botanical-sage',
        'bg-[#F1E5D1] text-[#27271D] border border-[#D4C4A8]': {{ $themeExpr }} === 'vintage-postcard'
    }"
>
    {{-- Single-source inner framing across Home preview, /write live preview, and /open sheet --}}
    <div
        x-show="{{ $themeExpr }} === 'midnight-ink'"
        class="pointer-events-none absolute inset-3.5 border border-[#C7B27B]/45 rounded-md"
    ></div>
    <img
        x-show="{{ $themeExpr }} === 'botanical-sage'"
        src="/assets/plates/sage-botanical-frame.png"
        alt=""
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-50"
    >
    <div
        x-show="{{ $themeExpr }} === 'vintage-postcard'"
        class="pointer-events-none absolute inset-3.5 border border-[#B8A78B]/70 rounded-sm"
    ></div>

    <div class="relative z-10 {{ $variant === 'preview' ? 'flex-1' : '' }}">
        <header
            class="flex flex-wrap items-start justify-between gap-4 {{ $headerPad }} border-b"
            :class="{{ $themeExpr }} === 'midnight-ink' ? 'border-[#C7B27B]/30' : 'border-current/15'"
        >
            <div>
                <{{ $headingTag }}
                    class="{{ $headingClasses }}"
                    @if ($titleExpr) x-text="{{ $titleExpr }}" @endif
                >{{ $title }}</{{ $headingTag }}>

                @if ($meta || $metaExpr)
                    <p
                        class="mt-1.5 text-xs uppercase tracking-[0.12em]"
                        :class="{{ $themeExpr }} === 'vintage-postcard' ? 'font-mono' : 'font-sans'"
                        :style="{{ $themeExpr }} === 'midnight-ink' ? 'color:#C7B27B' : 'opacity:0.72'"
                        @if ($metaExpr) x-text="{{ $metaExpr }}" @endif
                    >{{ $meta }}</p>
                @endif
            </div>

            <img
                x-show="{{ $themeExpr }} === 'classic-ivory' || {{ $themeExpr }} === 'midnight-ink'"
                src="/assets/plates/wax-seal-crimson.png"
                alt="Crimson wax seal"
                class="{{ $sealSize }} object-contain rounded-full shrink-0"
            >
            <img
                x-show="{{ $themeExpr }} === 'botanical-sage'"
                src="/assets/plates/wax-seal-olive.png"
                alt="Olive wax seal"
                class="{{ $sealSize }} object-contain rounded-full shrink-0"
            >
            <img
                x-show="{{ $themeExpr }} === 'vintage-postcard'"
                src="/assets/plates/postcard-stamp.png"
                alt="Vintage postmark stamp"
                class="{{ $stampSize }} object-contain shrink-0"
            >
        </header>

        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="relative z-10">
            {{ $footer }}
        </div>
    @endif
</article>
