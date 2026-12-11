<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DearFuture — Words kept still until the day they are meant to arrive</title>
    <meta name="description" content="Write a private letter to your future self or someone you love. No account needed. Sealed until delivery day, then opened with a wax seal on paper you choose.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ activeTheme: 'classic-ivory', mobileMenu: false }" class="overflow-x-clip">
    <div class="df-home-desktop-shell">
        {{-- Sticky Left Archival Navigation Rail across full desktop scroll --}}
        <aside class="df-home-rail-track" aria-label="Primary navigation">
            <div class="df-home-rail-sticky">
                <a
                    href="/"
                    aria-label="DearFuture home"
                    style="position:absolute; left:25.5%; top:3.70%; width:48.2%; height:8.99%; display:block;"
                >
                    <img
                        src="/assets/plates/brand-emblem.png"
                        alt="DearFuture circular ink wave crest"
                        style="width:100%; height:100%; object-fit:contain;"
                    >
                </a>

                <div
                    style="position:absolute; left:11.3%; top:12.96%; width:76.6%; height:2.65%; display:flex; align-items:center; justify-content:center; font-family:var(--font-sans); font-size:7.8cqi; letter-spacing:0.22em; color:#3D434E; font-weight:400; text-transform:uppercase;"
                >DEARFUTURE</div>

                <div style="position:absolute; left:14%; top:17.4%; width:72%; height:1px; background:#DFDFD7;"></div>

                <nav aria-label="Main">
                    <a
                        href="/"
                        aria-current="page"
                        style="position:absolute; left:11.3%; top:20.90%; width:76.6%; height:3.70%; display:flex; align-items:center; gap:6.2cqi; text-decoration:none; color:#0B192F; font-family:var(--font-sans); font-size:8.85cqi;"
                    >
                        <span style="width:15.6cqi; height:15.6cqi; border-radius:999px; background:#0A1C35; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="56%" height="56%" viewBox="0 0 24 24" fill="none" stroke="#F7F7EC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/></svg>
                        </span>
                        <span>Home</span>
                    </a>

                    <a
                        href="/write"
                        style="position:absolute; left:11.3%; top:25.93%; width:80.8%; height:3.70%; display:flex; align-items:center; gap:6.2cqi; text-decoration:none; color:#5A5E66; font-family:var(--font-sans); font-size:8.85cqi;"
                        class="hover:text-[#0B192F] transition-colors"
                    >
                        <span style="width:15.6cqi; height:15.6cqi; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="68%" height="68%" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/></svg>
                        </span>
                        <span>Write a letter</span>
                    </a>

                    <a
                        href="/how-it-works"
                        style="position:absolute; left:11.3%; top:30.95%; width:80.8%; height:3.70%; display:flex; align-items:center; gap:6.2cqi; text-decoration:none; color:#5A5E66; font-family:var(--font-sans); font-size:8.85cqi;"
                        class="hover:text-[#0B192F] transition-colors"
                    >
                        <span style="width:15.6cqi; height:15.6cqi; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="68%" height="68%" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h7a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-7a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h8z"/></svg>
                        </span>
                        <span>How it works</span>
                    </a>

                    <a
                        href="/privacy"
                        style="position:absolute; left:11.3%; top:35.98%; width:76.6%; height:3.70%; display:flex; align-items:center; gap:6.2cqi; text-decoration:none; color:#5A5E66; font-family:var(--font-sans); font-size:8.85cqi;"
                        class="hover:text-[#0B192F] transition-colors"
                    >
                        <span style="width:15.6cqi; height:15.6cqi; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="68%" height="68%" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        </span>
                        <span>Privacy</span>
                    </a>
                </nav>

                <div style="position:absolute; left:14%; top:86.2%; width:72%; height:1px; background:#DFDFD7;"></div>

                <div
                    style="position:absolute; left:9.9%; top:89.15%; width:79.4%; height:6.88%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4.2cqi; color:#767676; font-family:var(--font-sans); font-size:7.4cqi; text-align:center;"
                >
                    <svg width="20%" height="auto" viewBox="0 0 24 18" fill="none" stroke="#8A8C8D" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1.5" y="1.5" width="21" height="15" rx="2"/><path d="M2 2.5L12 10l10-7.5"/></svg>
                    <span>No account needed</span>
                </div>
            </div>
        </aside>

        {{-- Continuous Right Basin (Desktop Hero + Mobile Hero + Below-the-Fold Sections) --}}
        <div class="min-w-0">
            {{-- =======================================================================
                 DESKTOP FIRST VIEWPORT (89.51% basin width -> coordinates mapped 1:1)
                 ======================================================================= --}}
            <section
                class="df-hero-stage"
                data-ink-stage
                aria-label="DearFuture opening"
            >
                <img
                    src="/assets/plates/paper-ground.png"
                    alt=""
                    aria-hidden="true"
                    style="position:absolute; left:10.89%; top:1.85%; width:10.31%; height:12.17%; object-fit:cover; pointer-events:none;"
                >
                <img
                    src="/assets/plates/suminagashi-ink.png"
                    alt=""
                    aria-hidden="true"
                    data-ink-plate
                    class="df-hero-plate-ink"
                    style="mask-image:linear-gradient(132deg, transparent 0%, transparent 30%, rgba(0,0,0,0.32) 46%, black 60%, black 90%, transparent 100%), linear-gradient(to bottom, black 0%, black 82%, rgba(0,0,0,0.45) 94%, transparent 100%); mask-composite:intersect; -webkit-mask-image:linear-gradient(132deg, transparent 0%, transparent 30%, rgba(0,0,0,0.32) 46%, black 60%, black 90%, transparent 100%), linear-gradient(to bottom, black 0%, black 82%, rgba(0,0,0,0.45) 94%, transparent 100%); -webkit-mask-composite:source-in;"
                >

                {{-- Main editorial headline, subcopy, and actions --}}
                <h1
                    data-thesis
                    style="position:absolute; left:4.40%; top:19.84%; width:51.4%; margin:0; font-family:'Pochaevsk', Georgia, serif; font-size:3.82cqi; line-height:1.15; letter-spacing:-0.015em; font-weight:400; color:#0B192F; z-index:10;"
                >Words kept still until the day<br>they are meant to arrive.</h1>

                <p
                    style="position:absolute; left:4.40%; top:37.2%; width:40.2%; margin:0; font-family:'Actor', sans-serif; font-size:1.37cqi; line-height:1.48; font-weight:400; color:#4C4B48; z-index:10;"
                >Write a private letter to your future self or someone you love.<br>Sealed until delivery day, with no login and no peeking.</p>

                <a
                    href="/write"
                    data-primary-action
                    style="position:absolute; left:4.74%; top:46.30%; width:11.47%; height:6.08%; display:inline-flex; align-items:center; justify-content:center; background:#081838; color:#F6F6F5; border-radius:7px; text-decoration:none; font-family:'Actor', sans-serif; font-size:1.25cqi; letter-spacing:0.01em; z-index:10;"
                    class="hover:bg-[#132952] transition-colors"
                >Write a letter</a>

                <a
                    href="#sample-preview"
                    style="position:absolute; left:17.29%; top:46.30%; width:15.96%; height:6.08%; display:inline-flex; align-items:center; justify-content:center; background:rgba(248, 248, 240, 0.84); color:#142238; border:1.25px solid #4F5765; border-radius:7px; text-decoration:none; font-family:'Actor', sans-serif; font-size:1.25cqi; letter-spacing:0.01em; z-index:10;"
                    class="hover:bg-[#EFECE0] transition-colors"
                >Read a sample letter</a>

                {{-- Card 1: Midnight Ink with concave inverted-arc gold corner brackets --}}
                <button
                    type="button"
                    @click="activeTheme = 'midnight-ink'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})"
                    class="df-paper-card"
                    style="left:4.74%; top:61.11%; width:21.62%; height:26.19%; background:#243547; border:0; z-index:10;"
                    aria-label="Preview Midnight Ink stationery"
                >
                    <span style="position:absolute; inset:0.75cqi; border:1px solid rgba(198,180,134,0.62); pointer-events:none;">
                        <span class="df-midnight-corner" style="top:-1px; left:-1px; border-width:0 1px 1px 0; border-bottom-right-radius:999px;"></span>
                        <span class="df-midnight-corner" style="top:-1px; right:-1px; border-width:0 0 1px 1px; border-bottom-left-radius:999px;"></span>
                        <span class="df-midnight-corner" style="bottom:-1px; left:-1px; border-width:1px 1px 0 0; border-top-right-radius:999px;"></span>
                        <span class="df-midnight-corner" style="bottom:-1px; right:-1px; border-width:1px 0 0 1px; border-top-left-radius:999px;"></span>
                    </span>
                    <span style="position:absolute; inset:1.12cqi; border:1px solid rgba(198,180,134,0.28); pointer-events:none;"></span>
                    <span style="position:absolute; left:8%; right:8%; top:38.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.03em; line-height:1.15; color:#F2F4F4; font-weight:400;">Midnight Ink</span>
                    <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#848EA1;">SAMPLE PREVIEW</span>
                </button>

                {{-- Card 2: Classic Ivory (tightened connected cursive subtitle) --}}
                <button
                    type="button"
                    @click="activeTheme = 'classic-ivory'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})"
                    class="df-paper-card"
                    style="left:27.60%; top:61.11%; width:21.62%; height:26.19%; background:#F6F5E6; border:1px solid #DFDCCD; z-index:10;"
                    aria-label="Preview Classic Ivory stationery"
                >
                    <span style="position:absolute; inset:0.67cqi; border:1px solid rgba(196,190,174,0.58); border-radius:4px; pointer-events:none;"></span>
                    <img
                        src="/assets/plates/wax-seal-crimson.png"
                        alt=""
                        aria-hidden="true"
                        style="position:absolute; left:50%; top:10.6%; transform:translateX(-50%); width:4.66cqi; height:4.66cqi; object-fit:contain; pointer-events:none;"
                    >
                    <span style="position:absolute; left:8%; right:8%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#1E2A38; font-weight:400;">Classic Ivory</span>
                    <span style="position:absolute; left:8%; right:8%; top:55.2%; font-family:'Caveat', Georgia, cursive; font-size:1.68cqi; font-weight:500; letter-spacing:-0.01em; line-height:1.2; color:#232C36;">To me on my 30th birthday</span>
                    <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#928F84;">SAMPLE PREVIEW</span>
                </button>

                {{-- Card 3: Botanical Sage --}}
                <button
                    type="button"
                    @click="activeTheme = 'botanical-sage'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})"
                    class="df-paper-card"
                    style="left:50.45%; top:61.11%; width:21.62%; height:26.19%; background:#D7DCCC; border:0; z-index:10;"
                    aria-label="Preview Botanical Sage stationery"
                >
                    <img
                        src="/assets/plates/sage-botanical-frame.png"
                        alt=""
                        aria-hidden="true"
                        style="position:absolute; inset:2px; width:calc(100% - 4px); height:calc(100% - 4px); object-fit:cover; border-radius:6px; pointer-events:none;"
                    >
                    <img
                        src="/assets/plates/wax-seal-olive.png"
                        alt=""
                        aria-hidden="true"
                        style="position:absolute; left:50%; top:10.6%; transform:translateX(-50%); width:4.66cqi; height:4.66cqi; object-fit:contain; pointer-events:none; z-index:2;"
                    >
                    <span style="position:absolute; left:8%; right:8%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#1F2D1D; font-weight:400; z-index:3;">Botanical Sage</span>
                    <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#6E7567; z-index:3;">SAMPLE PREVIEW</span>
                </button>

                {{-- Card 4: Vintage Postcard (split vertical divider clearing title & label + double hairline border) --}}
                <button
                    type="button"
                    @click="activeTheme = 'vintage-postcard'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})"
                    class="df-paper-card"
                    style="left:73.32%; top:61.11%; width:21.62%; height:26.19%; background:#F1E5D1; border:1px solid #CBB99B; box-shadow:inset 0 0 18px rgba(176,154,118,0.22), 0 6px 18px rgba(15,24,38,0.08); z-index:10;"
                    aria-label="Preview Vintage Postcard stationery"
                >
                    <span style="position:absolute; inset:0.55cqi; border:1px solid rgba(174,156,128,0.72); border-radius:3px; pointer-events:none;"></span>
                    <span style="position:absolute; inset:0.85cqi; border:1px solid rgba(186,170,145,0.45); border-radius:2px; pointer-events:none;"></span>
                    {{-- Upper & lower split vertical postcard rule — never crosses title or SAMPLE PREVIEW --}}
                    <span style="position:absolute; left:51%; top:14%; height:21%; width:1px; background:rgba(166,149,124,0.52); pointer-events:none;"></span>
                    <span style="position:absolute; left:51%; top:58%; height:20%; width:1px; background:rgba(166,149,124,0.52); pointer-events:none;"></span>
                    <span style="position:absolute; left:56%; right:9%; top:62%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
                    <span style="position:absolute; left:56%; right:9%; top:71%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
                    <span style="position:absolute; left:56%; right:9%; top:80%; height:1px; background:rgba(166,149,124,0.45); pointer-events:none;"></span>
                    <img
                        src="/assets/plates/postcard-stamp.png"
                        alt=""
                        aria-hidden="true"
                        style="position:absolute; right:3.8%; top:10%; width:7.82cqi; height:4.66cqi; object-fit:contain; pointer-events:none; z-index:2;"
                    >
                    <span style="position:absolute; left:6%; right:6%; top:39.5%; font-family:'Pochaevsk', Georgia, serif; font-size:2.16cqi; letter-spacing:0.015em; line-height:1.15; color:#27271D; font-weight:400; z-index:3;">Vintage Postcard</span>
                    <span style="position:absolute; left:10%; right:10%; bottom:12%; font-family:'Actor', sans-serif; font-size:0.87cqi; letter-spacing:0.10em; text-transform:uppercase; color:#867D6B; z-index:3;">SAMPLE PREVIEW</span>
                </button>

                {{-- Bottom hairline rule and 3-step strip --}}
                <div
                    style="position:absolute; left:4.74%; top:calc(90.48% + 2px); width:90.10%; height:1.5px; background:#CFCFC4; z-index:10;"
                    aria-hidden="true"
                ></div>

                <div
                    style="position:absolute; left:34.16%; top:93.39%; width:31.26%; height:3.97%; display:flex; align-items:center; justify-content:center; gap:1.17cqi; font-family:'Actor', sans-serif; font-size:1.25cqi; color:#545450; z-index:10;"
                >
                    <span>Write</span>
                    <span aria-hidden="true" style="color:#A6A59E;">·</span>
                    <span>Confirm &amp; Seal</span>
                    <span aria-hidden="true" style="color:#A6A59E;">·</span>
                    <span>Open on Arrival</span>
                </div>
            </section>

            {{-- =======================================================================
                 MOBILE & TABLET FIRST VIEWPORT (< 960px)
                 ======================================================================= --}}
            <section class="df-mobile-hero relative overflow-hidden border-b border-[#DFDFD7]">
                <img
                    src="/assets/plates/suminagashi-ink.png"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute -top-4 -right-6 w-72 h-52 object-cover opacity-85"
                    style="mask-image:radial-gradient(ellipse 80% 80% at 85% 25%, black 35%, transparent 95%); -webkit-mask-image:radial-gradient(ellipse 80% 80% at 85% 25%, black 35%, transparent 95%);"
                >

                <header class="relative z-10 flex items-center justify-between px-5 py-4 border-b border-[#E4E4DC] bg-[#F7F7ED]/90">
                    <a href="/" class="flex items-center gap-2.5 no-underline">
                        <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-9 h-9 object-contain">
                        <span class="font-sans text-xs tracking-[0.22em] uppercase text-[#142238]">DearFuture</span>
                    </a>
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="px-3 py-1.5 text-sm text-[#142238] border border-[#C9C9BE] rounded-md bg-[#FAF9F1]"
                        :aria-expanded="mobileMenu"
                    >Menu</button>
                </header>

                <nav x-show="mobileMenu" x-cloak class="relative z-20 px-5 py-4 bg-[#F7F7ED] border-b border-[#E4E4DC] space-y-2 text-sm">
                    <a href="/" class="block py-1.5 text-[#0B192F] font-medium">Home</a>
                    <a href="/write" class="block py-1.5 text-[#4C4B48]">Write a letter</a>
                    <a href="/how-it-works" class="block py-1.5 text-[#4C4B48]">How it works</a>
                    <a href="/privacy" class="block py-1.5 text-[#4C4B48]">Privacy</a>
                </nav>

                <div class="relative z-10 px-5 pt-10 pb-8">
                    <h1 class="font-serif text-[2.15rem] leading-[1.15] tracking-[-0.015em] text-[#0B192F] max-w-[16ch]">
                        Words kept still until the day they are meant to arrive.
                    </h1>
                    <p class="mt-4 text-[15.5px] leading-relaxed text-[#4C4B48] max-w-md">
                        Write a private letter to your future self or someone you love. Sealed until delivery day, with no login and no peeking.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="/write" class="inline-flex items-center justify-center px-5 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline">Write a letter</a>
                        <a href="#sample-preview" class="inline-flex items-center justify-center px-5 py-3 rounded-[7px] border border-[#4F5765] bg-[#F8F8F0]/90 text-[#142238] text-[15px] no-underline">Read a sample letter</a>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-3">
                        <button type="button" @click="activeTheme = 'midnight-ink'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})" class="relative h-28 rounded-lg bg-[#243547] p-3 text-center shadow-sm">
                            <span class="block font-serif text-lg text-[#F2F4F4] mt-3">Midnight Ink</span>
                            <span class="block mt-3 text-[9.5px] tracking-[0.1em] uppercase text-[#9BA5B4]">Sample preview</span>
                        </button>
                        <button type="button" @click="activeTheme = 'classic-ivory'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})" class="relative h-28 rounded-lg bg-[#F6F5E6] border border-[#DFDCCD] p-3 text-center shadow-sm">
                            <img src="/assets/plates/wax-seal-crimson.png" alt="" class="w-7 h-7 mx-auto object-contain">
                            <span class="block font-serif text-lg text-[#1E2A38] mt-1">Classic Ivory</span>
                            <span class="block text-[9.5px] tracking-[0.1em] uppercase text-[#8C897E]">Sample preview</span>
                        </button>
                        <button type="button" @click="activeTheme = 'botanical-sage'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})" class="relative h-28 rounded-lg bg-[#D7DCCC] border border-[#B7C2AC] p-3 text-center shadow-sm">
                            <img src="/assets/plates/wax-seal-olive.png" alt="" class="w-7 h-7 mx-auto object-contain">
                            <span class="block font-serif text-lg text-[#1F2D1D] mt-1">Botanical Sage</span>
                            <span class="block text-[9.5px] tracking-[0.1em] uppercase text-[#5C6555]">Sample preview</span>
                        </button>
                        <button type="button" @click="activeTheme = 'vintage-postcard'; document.getElementById('sample-preview')?.scrollIntoView({behavior:'smooth'})" class="relative h-28 rounded-lg bg-[#F1E5D1] border border-[#D6C7AE] p-3 text-center shadow-sm">
                            <span class="block font-serif text-lg text-[#27271D] mt-3">Vintage Postcard</span>
                            <span class="block mt-3 text-[9.5px] tracking-[0.1em] uppercase text-[#7D7262]">Sample preview</span>
                        </button>
                    </div>

                    <p class="mt-6 pt-4 border-t border-[#DFDFD7] text-center text-sm text-[#545450]">
                        Write &middot; Confirm &amp; Seal &middot; Open on Arrival
                    </p>
                </div>
            </section>

            {{-- =======================================================================
                 BELOW-THE-FOLD EDITORIAL SECTIONS
                 ======================================================================= --}}
            <main class="relative px-6 sm:px-10 lg:px-16 overflow-hidden">
                {{-- Subtle world-consistent feather-wash ink current echoing along the lower-right margin --}}
                <img
                    src="/assets/plates/suminagashi-ink.png"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none select-none hidden lg:block absolute bottom-24 -right-24 w-[32rem] h-[22rem] object-cover opacity-22"
                    style="mask-image:radial-gradient(ellipse 75% 75% at 75% 50%, black 25%, transparent 90%); -webkit-mask-image:radial-gradient(ellipse 75% 75% at 75% 50%, black 25%, transparent 90%);"
                >

                {{-- Section 2: Interactive Stationery & Sample Letter Preview --}}
                <section id="sample-preview" class="relative z-10 max-w-5xl mx-auto py-20 lg:py-28 border-b border-[#DFDFD7]">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                        <div>
                            <h2 class="font-serif text-3xl sm:text-4xl text-[#0B192F] leading-tight">
                                Four quiet papers for words worth keeping
                            </h2>
                            <p class="mt-3 text-[16px] text-[#4C4B48] max-w-xl leading-relaxed">
                                Choose how your letter will feel when it finally arrives. Every sample below is an illustrative example so you can preview the paper, margins, and seal before you write.
                            </p>
                        </div>

                        <div class="flex flex-wrap lg:flex-nowrap shrink-0 gap-2" role="tablist" aria-label="Paper styles">
                            <template x-for="tab in [
                                { id: 'classic-ivory', label: 'Classic Ivory' },
                                { id: 'midnight-ink', label: 'Midnight Ink' },
                                { id: 'botanical-sage', label: 'Botanical Sage' },
                                { id: 'vintage-postcard', label: 'Vintage Postcard' }
                            ]" :key="tab.id">
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="activeTheme === tab.id"
                                    @click="activeTheme = tab.id"
                                    x-text="tab.label"
                                    :class="activeTheme === tab.id
                                        ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]'
                                        : 'bg-[#FAF9F1] text-[#353C46] border-[#D0CFC4] hover:border-[#7B838E]'"
                                    class="px-3.5 py-2 rounded-md text-sm border transition-colors cursor-pointer"
                                ></button>
                            </template>
                        </div>
                    </div>

                    {{-- Live Sample Letter Sheet (heading leads; metadata sits cleanly below heading) --}}
                    <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        <article
                            class="lg:col-span-8 rounded-xl p-8 sm:p-12 transition-all duration-300 relative overflow-hidden shadow-[0_14px_38px_rgba(14,25,44,0.09)]"
                            :class="{
                                'bg-[#F6F5E6] text-[#1C2634] border border-[#DDD9C8]': activeTheme === 'classic-ivory',
                                'bg-[#243547] text-[#F2F4F4] border border-[#3E5369]': activeTheme === 'midnight-ink',
                                'bg-[#D7DCCC] text-[#1F2D1D] border border-[#B0BCAA]': activeTheme === 'botanical-sage',
                                'bg-[#F1E5D1] text-[#27271D] border border-[#D4C4A8]': activeTheme === 'vintage-postcard'
                            }"
                        >
                            <div
                                x-show="activeTheme === 'midnight-ink'"
                                class="pointer-events-none absolute inset-3 border border-[#C7B27B]/45 rounded-md"
                            ></div>
                            <img
                                x-show="activeTheme === 'botanical-sage'"
                                src="/assets/plates/sage-botanical-frame.png"
                                alt=""
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-55"
                            >
                            <div
                                x-show="activeTheme === 'vintage-postcard'"
                                class="pointer-events-none absolute inset-3 border border-[#B8A78B]/70 rounded-sm"
                            ></div>

                            <div class="relative z-10">
                                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b"
                                    :class="activeTheme === 'midnight-ink' ? 'border-[#C7B27B]/30' : 'border-current/15'">
                                    <div>
                                        <h3 class="font-serif text-2xl sm:text-3xl leading-snug">
                                            To me on my 30th birthday
                                        </h3>
                                        <p
                                            class="mt-1.5 text-xs uppercase tracking-[0.12em]"
                                            :class="activeTheme === 'vintage-postcard' ? 'font-mono' : 'font-sans'"
                                            :style="activeTheme === 'midnight-ink' ? 'color:#C7B27B' : 'opacity:0.7'"
                                        >Sample letter &middot; Written Oct 14, 2026 &middot; Opens Oct 14, 2029</p>
                                    </div>

                                    <img
                                        x-show="activeTheme === 'classic-ivory' || activeTheme === 'midnight-ink'"
                                        src="/assets/plates/wax-seal-crimson.png"
                                        alt="Crimson wax seal"
                                        class="w-14 h-14 object-contain rounded-full"
                                    >
                                    <img
                                        x-show="activeTheme === 'botanical-sage'"
                                        src="/assets/plates/wax-seal-olive.png"
                                        alt="Olive wax seal"
                                        class="w-14 h-14 object-contain rounded-full"
                                    >
                                    <img
                                        x-show="activeTheme === 'vintage-postcard'"
                                        src="/assets/plates/postcard-stamp.png"
                                        alt="Vintage postmark Oct 14, 2029"
                                        class="w-28 h-16 object-contain"
                                    >
                                </div>

                                <div class="mt-7 space-y-4 font-serif text-[18px] leading-[1.82] max-w-[62ch]">
                                    <p>Dear future me,</p>
                                    <p>
                                        I am writing this on a quiet Sunday evening with rain tapping against the window, wondering which rooms feel like home to you now. Right now everything feels slightly unfinished — the new city, the half-unpacked bookshelves, the big choices still waiting for an answer.
                                    </p>
                                    <blockquote class="pl-5 border-l-2 italic opacity-90" :class="activeTheme === 'midnight-ink' ? 'border-[#C7B27B]' : 'border-current/35'">
                                        &ldquo;Remember how small the worries from three years ago look today. Be just as gentle with yourself tonight.&rdquo;
                                    </blockquote>
                                    <p>
                                        I hope you kept the Sunday morning walks by the water, called the people who matter without waiting for an occasion, and still pause long enough to notice a good cup of coffee.
                                    </p>
                                </div>

                                <div class="mt-8 pt-6 border-t flex flex-col sm:flex-row sm:items-start justify-between gap-4 text-sm"
                                    :class="activeTheme === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-80'">
                                    <div>
                                        <span class="uppercase tracking-[0.12em] text-xs block opacity-75">Today&rsquo;s snapshot</span>
                                        <p class="mt-1">Mood: <strong>Reflective</strong></p>
                                    </div>
                                    <div class="max-w-sm">
                                        <span class="text-xs block opacity-75">What is one thing you hope you never forget about today?</span>
                                        <p class="mt-1 font-serif italic">&ldquo;The smell of cedar and rain on the balcony right before dusk.&rdquo;</p>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <div class="lg:col-span-4 space-y-6 lg:pt-2">
                            <div class="pb-6 border-b border-[#DFDFD7]">
                                <h3 class="font-serif text-xl text-[#0B192F]" x-text="{
                                    'classic-ivory': 'Classic Ivory',
                                    'midnight-ink': 'Midnight Ink',
                                    'botanical-sage': 'Botanical Sage',
                                    'vintage-postcard': 'Vintage Postcard'
                                }[activeTheme]"></h3>
                                <p class="mt-2 text-[15px] text-[#4C4B48] leading-relaxed" x-text="{
                                    'classic-ivory': 'Warm cream paper with dark charcoal serif lettering and a hand-pressed crimson wax seal.',
                                    'midnight-ink': 'Deep indigo stationery with pale ivory serif prose and muted gold hairline rules for evening reflection.',
                                    'botanical-sage': 'Pale sage green paper framed by pressed olive sprigs and an olive wax seal.',
                                    'vintage-postcard': 'Warm parchment stock with classic postcard borders, monospace accents, and a dated postmark.'
                                }[activeTheme]"></p>
                            </div>

                            <div class="space-y-3">
                                <a
                                    :href="'/write?theme=' + activeTheme"
                                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline hover:bg-[#132952] transition-colors"
                                >Write on this paper</a>
                                <a
                                    :href="'/open/sample-30th-birthday?theme=' + activeTheme"
                                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded-[7px] border border-[#4F5765] bg-[#FAF9F1] text-[#142238] text-[15px] no-underline hover:bg-[#EFECE0] transition-colors"
                                >Try the wax-seal opening</a>
                            </div>

                            <p class="text-sm text-[#6A6A63] leading-relaxed">
                                Delivered letters stay open at their private link so you can return anytime, or print and save a clean PDF keepsake.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Section 3: How a Sealed Letter Travels --}}
                <section class="relative z-10 max-w-5xl mx-auto py-20 lg:py-28 border-b border-[#DFDFD7]">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                        <div class="lg:col-span-5">
                            <h2 class="font-serif text-3xl sm:text-4xl text-[#0B192F] leading-tight">
                                Sealed the moment you confirm. Unread until arrival day.
                            </h2>
                            <p class="mt-4 text-[16px] text-[#4C4B48] leading-relaxed">
                                DearFuture is built around patience and privacy. You never create an account, and once a letter is sealed, not even you — or anyone at DearFuture — can peek inside until the day it belongs to.
                            </p>
                            <div class="mt-6 flex gap-5 text-sm">
                                <a href="/how-it-works" class="text-[#0B192F] underline hover:text-[#8B292B]">Read how it works</a>
                                <a href="/privacy" class="text-[#0B192F] underline hover:text-[#8B292B]">How we keep letters private</a>
                            </div>
                        </div>

                        <ol class="lg:col-span-7 divide-y divide-[#DFDFD7] border-t border-b border-[#DFDFD7] list-none p-0 m-0">
                            <li class="py-7 grid grid-cols-12 gap-4 items-baseline">
                                <span class="col-span-2 font-serif text-2xl text-[#8A8F99] tabular-nums">1</span>
                                <div class="col-span-10">
                                    <h3 class="font-serif text-xl text-[#0B192F]">Write without signing up</h3>
                                    <p class="mt-2 text-[15.5px] text-[#4C4B48] leading-relaxed">
                                        Write to yourself or someone you care about. Pick an exact arrival date up to ten years ahead, or choose a Surprise Date window so even you do not know the exact day it arrives.
                                    </p>
                                </div>
                            </li>
                            <li class="py-7 grid grid-cols-12 gap-4 items-baseline">
                                <span class="col-span-2 font-serif text-2xl text-[#8A8F99] tabular-nums">2</span>
                                <div class="col-span-10">
                                    <h3 class="font-serif text-xl text-[#0B192F]">Confirm your email to seal it</h3>
                                    <p class="mt-2 text-[15.5px] text-[#4C4B48] leading-relaxed">
                                        We send a confirmation link to your inbox. Clicking it seals your letter and sends you a private manage link in case your email address changes before arrival day. Add an optional secret phrase for an extra private lock only you know.
                                    </p>
                                </div>
                            </li>
                            <li class="py-7 grid grid-cols-12 gap-4 items-baseline">
                                <span class="col-span-2 font-serif text-2xl text-[#8A8F99] tabular-nums">3</span>
                                <div class="col-span-10">
                                    <h3 class="font-serif text-xl text-[#0B192F]">Break the wax seal on arrival day</h3>
                                    <p class="mt-2 text-[15.5px] text-[#4C4B48] leading-relaxed">
                                        On the scheduled morning, a quiet sealed-envelope email arrives with your personal letter link. Break the wax seal on screen, read your words on your chosen paper, and print or save a PDF copy to keep.
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </section>

                {{-- Section 4: Myself vs Someone Else & Closing Invitation --}}
                <section class="relative z-10 max-w-5xl mx-auto py-20 lg:py-24">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pb-16 border-b border-[#DFDFD7]">
                        <div>
                            <h2 class="font-serif text-2xl text-[#0B192F]">A quiet note to your future self</h2>
                            <p class="mt-3 text-[15.5px] text-[#4C4B48] leading-relaxed">
                                Capture who you are tonight — your mood, a small detail you never want to forget, and a hope for the road ahead. Open it on a birthday, an anniversary, or a surprise morning years from now.
                            </p>
                        </div>
                        <div>
                            <h2 class="font-serif text-2xl text-[#0B192F]">A surprise letter for someone you love</h2>
                            <p class="mt-3 text-[15.5px] text-[#4C4B48] leading-relaxed">
                                They receive zero emails until arrival day so the surprise stays completely intact. Every letter to another person includes your name — never anonymous — and lets recipients opt out in one click if they ever wish.
                            </p>
                        </div>
                    </div>

                    <div class="pt-16 pb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                        <div>
                            <h2 class="font-serif text-3xl text-[#0B192F]">Ready to put something down for later?</h2>
                            <p class="mt-2 text-[15.5px] text-[#4C4B48]">No account, no subscription, no clutter. Just a quiet sheet of paper.</p>
                        </div>
                        <a
                            href="/write"
                            class="inline-flex items-center justify-center px-7 py-3.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15.5px] no-underline hover:bg-[#132952] transition-colors shrink-0"
                        >Write a letter</a>
                    </div>

                    {{-- Public-only footer (strictly separated from private ADMIN_PATH) --}}
                    <footer class="mt-14 pt-8 pb-10 border-t border-[#DFDFD7] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#6E6E66]">
                        <div class="flex items-center gap-3">
                            <img src="/assets/plates/brand-emblem.png" alt="" aria-hidden="true" class="w-7 h-7 object-contain">
                            <span>DearFuture &middot; Private letters across time</span>
                        </div>
                        <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="Footer">
                            <a href="/write" class="hover:text-[#0B192F] no-underline">Write a letter</a>
                            <a href="/how-it-works" class="hover:text-[#0B192F] no-underline">How it works</a>
                            <a href="/privacy" class="hover:text-[#0B192F] no-underline">Privacy</a>
                            <a href="/open/sample-30th-birthday" class="hover:text-[#0B192F] no-underline">Sample letter</a>
                        </nav>
                    </footer>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
