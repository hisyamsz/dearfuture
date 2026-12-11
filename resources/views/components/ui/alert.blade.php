@props([
    'variant' => 'error',
    'title' => null,
])

@php
    $styles = match ($variant) {
        'success' => 'bg-[#EFF4EE] border-[#B5C6B1] text-[#243822]',
        'warning' => 'bg-[#FBF4E9] border-[#DFC9A6] text-[#543F24]',
        'info' => 'bg-[#F4F3E7] border-[#DDD9C8] text-[#5A5A52]',
        default => 'bg-[#FDF5F4] border-[#D8A8A8] text-[#6E1F21]',
    };

    $role = $variant === 'error' ? 'alert' : 'status';
@endphp

<div role="{{ $role }}" {{ $attributes->merge(['class' => "p-4 sm:p-5 rounded-lg border text-sm leading-relaxed {$styles}"]) }}>
    @if ($title)
        <p class="font-medium mb-1">{{ $title }}</p>
    @endif
    {{ $slot }}
</div>
