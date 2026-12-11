@props([
    'type' => 'text',
    'surface' => 'sheet',
])

@php
    $surfaceClasses = match ($surface) {
        'nested' => 'px-3.5 py-2.5 bg-[#F4F3E7] text-[15px]',
        'admin' => 'px-3.5 py-2 bg-[#FAF9F4] text-sm',
        default => 'px-3.5 py-2.5 bg-[#FAF9F1] text-[15px]',
    };
@endphp

<input
    type="{{ $type }}"
    {{ $attributes->merge(['class' => "w-full rounded-md border border-[#C9C9BE] text-[#0B192F] placeholder:text-[#8E8E85] {$surfaceClasses}"]) }}
>
