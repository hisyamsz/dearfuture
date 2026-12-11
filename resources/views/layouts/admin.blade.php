<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DearFuture Operations')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F5F0] text-[#0B192F] min-h-screen" style="background-image:none;">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[240px_1fr]">
        {{-- Content-blind Admin Rail --}}
        <aside class="bg-[#0B192F] text-[#E6E9EE] px-5 py-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 pb-5 border-b border-white/10">
                    <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-xs font-mono text-[#C7B27B]">DF</span>
                    <div>
                        <div class="text-xs tracking-[0.18em] uppercase text-white">DearFuture</div>
                        <div class="text-[11px] text-[#8E9DB3]">Operations Console</div>
                    </div>
                </div>

                <nav class="mt-6 space-y-1 text-sm" aria-label="Admin navigation">
                    @php
                        $adminLinks = [
                            ['route' => 'admin.dashboard', 'url' => '/admin', 'label' => 'Overview'],
                            ['route' => 'admin.deliveries', 'url' => '/admin/deliveries', 'label' => 'Deliveries monitor'],
                            ['route' => 'admin.moderation', 'url' => '/admin/moderation', 'label' => 'Safety & moderation'],
                            ['route' => 'admin.settings', 'url' => '/admin/settings', 'label' => 'Settings & audit log'],
                        ];
                    @endphp
                    @foreach ($adminLinks as $link)
                        @php $active = request()->routeIs($link['route']); @endphp
                        <a
                            href="{{ $link['url'] }}"
                            class="block px-3 py-2 rounded-md no-underline transition-colors {{ $active ? 'bg-white/12 text-white' : 'text-[#A6B3C6] hover:text-white hover:bg-white/5' }}"
                        >{{ $link['label'] }}</a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-8 pt-4 border-t border-white/10 space-y-3 text-xs text-[#98A6BA]">
                <p class="leading-relaxed">
                    <strong class="text-[#E6E9EE] block mb-0.5">Content-blind boundary</strong>
                    Letter titles, bodies, moods, reflections, and phrase hints are never loaded in admin queries or views.
                </p>
                <div class="flex items-center justify-between pt-2">
                    <a href="/" class="text-[#C7B27B] hover:underline no-underline">Public site</a>
                    <a href="/admin/login" class="text-[#98A6BA] hover:text-white no-underline">Sign out</a>
                </div>
            </div>
        </aside>

        {{-- Operational Canvas --}}
        <main class="min-w-0 px-6 sm:px-10 py-8">
            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
