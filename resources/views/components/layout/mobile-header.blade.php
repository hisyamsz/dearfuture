@props([
    'sticky' => true,
])

@php
    $navItems = [
        ['route' => 'home', 'url' => route('home'), 'label' => 'Home'],
        ['route' => 'write', 'url' => route('write'), 'label' => 'Write a letter'],
        ['route' => 'how-it-works', 'url' => route('how-it-works'), 'label' => 'How it works'],
        ['route' => 'privacy', 'url' => route('privacy'), 'label' => 'Privacy'],
    ];
@endphp

<div class="no-print df-mobile-bar {{ $sticky ? 'sticky top-0 z-30' : 'relative z-20' }} bg-[#F7F7ED]/95 border-b border-[#E4E4DC]">
    <header class="flex items-center justify-between px-5 py-3.5">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline">
            <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-8 h-8 object-contain">
            <span class="font-sans text-xs tracking-[0.22em] uppercase text-[#142238]">DearFuture</span>
        </a>
        <button
            type="button"
            @click="mobileMenu = !mobileMenu"
            class="px-3 py-1.5 text-sm text-[#142238] border border-[#C9C9BE] rounded-md bg-[#FAF9F1] cursor-pointer"
            :aria-expanded="mobileMenu"
        >Menu</button>
    </header>

    <nav x-show="mobileMenu" x-cloak class="px-5 py-3 border-t border-[#E4E4DC] bg-[#F7F7ED] space-y-1.5 text-sm" aria-label="Mobile navigation">
        @foreach ($navItems as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a
                href="{{ $item['url'] }}"
                @if ($isActive) aria-current="page" @endif
                class="block py-1.5 no-underline {{ $isActive ? 'text-[#0B192F] font-medium' : 'text-[#4C4B48] hover:text-[#0B192F]' }}"
            >{{ $item['label'] }}</a>
        @endforeach
    </nav>
</div>
