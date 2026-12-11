@props([
    'variant' => 'primary',
    'size' => 'lg',
    'type' => 'button',
    'href' => null,
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'border border-[#4F5765] bg-[#FAF9F1] text-[#142238] hover:bg-[#EFECE0]',
        'muted' => 'border border-[#C9C9BE] bg-[#FAF9F1] text-[#4C4B48] hover:bg-[#EFECE0]',
        'danger' => 'border border-[#C6999A] bg-[#FAF9F1] text-[#8B292B] hover:bg-[#FDF5F4]',
        'danger-solid' => 'bg-[#8B292B] text-white hover:bg-[#701E20]',
        'admin' => 'bg-[#0B192F] text-white hover:bg-[#172C4D]',
        default => 'bg-[#081838] text-[#F6F6F5] hover:bg-[#122852]',
    };

    $radiusClass = in_array($variant, ['danger', 'danger-solid', 'admin'], true)
        ? 'rounded-md'
        : 'rounded-[7px]';

    $sizeClasses = match ($size) {
        'xs' => 'px-3.5 py-1.5 text-xs',
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'xl' => 'px-7 py-3.5 text-[15.5px]',
        default => 'px-6 py-3 text-[15px]',
    };

    $baseClasses = 'inline-flex items-center justify-center gap-2 transition-colors disabled:opacity-60 cursor-pointer no-underline';
    $classes = trim("{$baseClasses} {$radiusClass} {$sizeClasses} {$variantClasses}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
