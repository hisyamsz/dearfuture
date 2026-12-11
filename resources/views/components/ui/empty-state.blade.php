@props([
    'title',
    'description' => null,
    'centered' => true,
])

<div {{ $attributes->merge(['class' => ($centered ? 'text-center ' : '').'space-y-4']) }}>
    <h2 class="font-serif text-2xl sm:text-3xl text-[#0B192F]">{{ $title }}</h2>
    @if ($description)
        <p class="text-[15.5px] text-[#4C4B48] leading-relaxed {{ $centered ? 'max-w-md mx-auto' : '' }}">
            {{ $description }}
        </p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="pt-2">
            {{ $slot }}
        </div>
    @endif
</div>
