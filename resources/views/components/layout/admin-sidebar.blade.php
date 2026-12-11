@php
    $adminLinks = [
        ['route' => 'admin.dashboard', 'url' => route('admin.dashboard'), 'label' => 'Overview'],
        ['route' => 'admin.deliveries', 'url' => route('admin.deliveries'), 'label' => 'Deliveries monitor'],
        ['route' => 'admin.moderation', 'url' => route('admin.moderation'), 'label' => 'Safety & moderation'],
        ['route' => 'admin.settings', 'url' => route('admin.settings'), 'label' => 'Settings & audit log'],
    ];
@endphp

<aside class="bg-[#0B192F] text-[#E6E9EE] px-5 py-6 flex flex-col justify-between" aria-label="Admin navigation">
    <div>
        <div class="flex items-center gap-3 pb-5 border-b border-white/10">
            <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-xs font-mono text-[#C7B27B]">DF</span>
            <div>
                <div class="text-xs tracking-[0.18em] uppercase text-white">DearFuture</div>
                <div class="text-[11px] text-[#8E9DB3]">Operations Console</div>
            </div>
        </div>

        <nav class="mt-6 space-y-1 text-sm" aria-label="Operations modules">
            @foreach ($adminLinks as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <a
                    href="{{ $link['url'] }}"
                    @if ($active) aria-current="page" @endif
                    class="block px-3 py-2 rounded-md no-underline transition-colors {{ $active ? 'bg-white/12 text-white' : 'text-[#A6B3C6] hover:text-white hover:bg-white/5' }}"
                >{{ $link['label'] }}</a>
            @endforeach
        </nav>
    </div>

    <div class="mt-8 pt-4 border-t border-white/10 space-y-3 text-xs text-[#98A6BA]">
        <p class="leading-relaxed">
            <strong class="text-[#E6E9EE] block mb-0.5">Content-blind boundary</strong>
            Admin queries and views never load letter titles, bodies, moods, reflections, or phrase hints.
        </p>
        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('home') }}" class="text-[#C7B27B] hover:underline no-underline">Public site</a>
            <a href="{{ route('admin.login') }}" class="text-[#98A6BA] hover:text-white no-underline">Sign out</a>
        </div>
    </div>
</aside>
