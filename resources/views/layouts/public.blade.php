<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DearFuture — Private letters across time')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ mobileMenu: false }" class="min-h-screen overflow-x-clip">
    <div class="df-app-shell">
        {{-- Desktop archival left rail (shared across all public pages) --}}
        <aside class="no-print hidden lg:flex flex-col justify-between sticky top-0 h-screen bg-[#F7F7ED]/95 border-r border-[#E4E4DC] px-4 py-7" aria-label="Primary navigation">
            <div>
                <a href="/" class="flex flex-col items-center text-center no-underline group">
                    <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-16 h-16 object-contain">
                    <span class="mt-2 font-sans text-[11px] tracking-[0.22em] uppercase text-[#3D434E] group-hover:text-[#0B192F]">DearFuture</span>
                </a>

                <div class="my-5 h-px bg-[#DFDFD7]"></div>

                <nav class="space-y-1.5" aria-label="Main">
                    @php
                        $navItems = [
                            ['route' => 'home', 'url' => '/', 'label' => 'Home', 'icon' => 'home'],
                            ['route' => 'write', 'url' => '/write', 'label' => 'Write a letter', 'icon' => 'write'],
                            ['route' => 'how-it-works', 'url' => '/how-it-works', 'label' => 'How it works', 'icon' => 'how'],
                            ['route' => 'privacy', 'url' => '/privacy', 'label' => 'Privacy', 'icon' => 'privacy'],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        @php $isActive = request()->routeIs($item['route']); @endphp
                        <a
                            href="{{ $item['url'] }}"
                            @if($isActive) aria-current="page" @endif
                            class="flex items-center gap-2.5 py-1.5 px-1 rounded-md no-underline text-[12.5px] transition-colors {{ $isActive ? 'text-[#0B192F]' : 'text-[#5A5E66] hover:text-[#0B192F]' }}"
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

        {{-- Mobile top header --}}
        <div class="no-print lg:hidden sticky top-0 z-30 bg-[#F7F7ED]/95 border-b border-[#E4E4DC]">
            <div class="flex items-center justify-between px-5 py-3.5">
                <a href="/" class="flex items-center gap-2.5 no-underline">
                    <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-8 h-8 object-contain">
                    <span class="font-sans text-xs tracking-[0.22em] uppercase text-[#142238]">DearFuture</span>
                </a>
                <button
                    type="button"
                    @click="mobileMenu = !mobileMenu"
                    class="px-3 py-1.5 text-sm text-[#142238] border border-[#C9C9BE] rounded-md bg-[#FAF9F1]"
                    :aria-expanded="mobileMenu"
                >Menu</button>
            </div>
            <nav x-show="mobileMenu" x-cloak class="px-5 py-3 border-t border-[#E4E4DC] space-y-1.5 text-sm">
                <a href="/" class="block py-1.5 text-[#4C4B48]">Home</a>
                <a href="/write" class="block py-1.5 text-[#4C4B48]">Write a letter</a>
                <a href="/how-it-works" class="block py-1.5 text-[#4C4B48]">How it works</a>
                <a href="/privacy" class="block py-1.5 text-[#4C4B48]">Privacy</a>
            </nav>
        </div>

        {{-- Main content basin --}}
        <div class="relative min-w-0">
            <img
                src="/assets/plates/suminagashi-ink.png"
                alt=""
                aria-hidden="true"
                class="no-print pointer-events-none select-none absolute top-0 right-0 w-[34rem] max-w-[65vw] h-64 object-cover opacity-55"
                style="mask-image:radial-gradient(ellipse 80% 85% at 88% 18%, black 30%, transparent 94%); -webkit-mask-image:radial-gradient(ellipse 80% 85% at 88% 18%, black 30%, transparent 94%);"
            >

            <main class="relative z-10 px-5 sm:px-10 lg:px-14 py-10 sm:py-14">
                @yield('content')
            </main>

            <footer class="no-print relative z-10 max-w-5xl mx-auto px-5 sm:px-10 lg:px-14 pb-10 pt-8 border-t border-[#DFDFD7] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#6E6E66]">
                <span>DearFuture &middot; Private letters across time</span>
                <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="Footer">
                    <a href="/" class="hover:text-[#0B192F] no-underline">Home</a>
                    <a href="/write" class="hover:text-[#0B192F] no-underline">Write a letter</a>
                    <a href="/how-it-works" class="hover:text-[#0B192F] no-underline">How it works</a>
                    <a href="/privacy" class="hover:text-[#0B192F] no-underline">Privacy</a>
                </nav>
            </footer>
        </div>
    </div>
</body>
</html>
