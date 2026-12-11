@php
    $navItems = [
        ['route' => 'home', 'url' => route('home'), 'label' => 'Home', 'icon' => 'home'],
        ['route' => 'write', 'url' => route('write'), 'label' => 'Write a letter', 'icon' => 'write'],
        ['route' => 'how-it-works', 'url' => route('how-it-works'), 'label' => 'How it works', 'icon' => 'how'],
        ['route' => 'privacy', 'url' => route('privacy'), 'label' => 'Privacy', 'icon' => 'privacy'],
    ];
@endphp

<aside
    class="no-print df-archival-rail flex-col justify-between self-start sticky top-0 z-20 h-screen bg-[#F7F7ED]/95 border-r border-[#E4E4DC] px-4 py-7"
    aria-label="Primary navigation"
>
    <div>
        <a href="{{ route('home') }}" class="flex flex-col items-center text-center no-underline group">
            <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-16 h-16 object-contain">
            <span class="mt-2 font-sans text-[11px] tracking-[0.22em] uppercase text-[#3D434E] group-hover:text-[#0B192F]">DearFuture</span>
        </a>

        <div class="my-5 h-px bg-[#DFDFD7]"></div>

        <nav class="space-y-1.5" aria-label="Main">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['route']); @endphp
                <a
                    href="{{ $item['url'] }}"
                    @if ($isActive) aria-current="page" @endif
                    class="flex items-center gap-2.5 py-1.5 px-1 rounded-md no-underline text-[12.5px] whitespace-nowrap transition-colors {{ $isActive ? 'text-[#0B192F]' : 'text-[#5A5E66] hover:text-[#0B192F]' }}"
                >
                    <span class="w-[22px] h-[22px] rounded-full inline-flex items-center justify-center shrink-0 {{ $isActive ? 'bg-[#0A1C35] text-[#F7F7EC]' : 'text-[#6E727A]' }}">
                        @if ($item['icon'] === 'home')
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/></svg>
                        @elseif ($item['icon'] === 'write')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/></svg>
                        @elseif ($item['icon'] === 'how')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h7a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-7a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h8z"/></svg>
                        @else
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        @endif
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="pt-5 border-t border-[#DFDFD7] flex flex-col items-center text-center gap-1.5 text-[10.5px] text-[#767676]">
        <svg width="20" height="15" viewBox="0 0 24 18" fill="none" stroke="#8A8C8D" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1.5" y="1.5" width="21" height="15" rx="2"/><path d="M2 2.5L12 10l10-7.5"/></svg>
        <span>No account needed</span>
    </div>
</aside>
