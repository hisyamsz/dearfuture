@props([
    'label',
    'value',
    'tone' => 'default',
])

@php
    $valueColor = match ($tone) {
        'delivered' => 'text-[#294D32]',
        'failed' => 'text-[#8B292B]',
        'muted' => 'text-[#5C5E64]',
        default => 'text-[#0B192F]',
    };
@endphp

<div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
    <div class="text-xs text-[#6E6E66]">{{ $label }}</div>
    <div class="mt-2 font-serif text-3xl tabular-nums {{ $valueColor }}">{{ number_format((int) $value) }}</div>
</div>
