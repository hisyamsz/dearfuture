@props([
    'variant' => 'ivory',
])

@php
    $isSage = $variant === 'sage';
    $envelopeClasses = $isSage
        ? 'bg-[#D8DDCC] border-[#B2BDA8]'
        : 'bg-[#F6F5E6] border-[#DDD9C8]';
    $flapStroke = $isSage ? '#9EAB93' : '#D8D3C0';
    $sealAsset = $isSage ? '/assets/plates/wax-seal-olive.png' : '/assets/plates/wax-seal-crimson.png';
    $sealAlt = $isSage ? 'Sealed olive wax stamp' : 'Sealed crimson wax stamp';
@endphp

<div class="w-48 h-32 mx-auto rounded-lg border relative flex items-center justify-center shadow-inner overflow-hidden {{ $envelopeClasses }}">
    <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 192 128" fill="none" aria-hidden="true">
        <path d="M0 0 L96 68 L192 0" stroke="{{ $flapStroke }}" stroke-width="1.25"/>
    </svg>
    <img src="{{ $sealAsset }}" alt="{{ $sealAlt }}" class="relative z-10 w-14 h-14 object-contain">
</div>
