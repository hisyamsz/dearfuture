@php
    $heroCards = [
        ['theme' => 'midnight-ink', 'style' => 'left:4.74%; top:61.11%; width:21.62%; height:26.19%;'],
        ['theme' => 'classic-ivory', 'style' => 'left:27.60%; top:61.11%; width:21.62%; height:26.19%;'],
        ['theme' => 'botanical-sage', 'style' => 'left:50.45%; top:61.11%; width:21.62%; height:26.19%;'],
        ['theme' => 'vintage-postcard', 'style' => 'left:73.32%; top:61.11%; width:21.62%; height:26.19%;'],
    ];
@endphp

{{-- Desktop First Viewport (89.51% basin width -> coordinates mapped 1:1) --}}
<section class="df-hero-stage" data-ink-stage aria-label="DearFuture opening">
    <img
        src="/assets/plates/suminagashi-ink.png"
        alt=""
        aria-hidden="true"
        data-ink-plate
        class="df-hero-plate-ink"
        style="mask-image:linear-gradient(132deg, transparent 0%, transparent 30%, rgba(0,0,0,0.32) 46%, black 60%, black 90%, transparent 100%), linear-gradient(to bottom, black 0%, black 82%, rgba(0,0,0,0.45) 94%, transparent 100%); mask-composite:intersect; -webkit-mask-image:linear-gradient(132deg, transparent 0%, transparent 30%, rgba(0,0,0,0.32) 46%, black 60%, black 90%, transparent 100%), linear-gradient(to bottom, black 0%, black 82%, rgba(0,0,0,0.45) 94%, transparent 100%); -webkit-mask-composite:source-in;"
    >

    <h1
        data-thesis
        style="position:absolute; left:4.40%; top:19.84%; width:51.4%; margin:0; font-family:'Pochaevsk', Georgia, serif; font-size:3.82cqi; line-height:1.15; letter-spacing:-0.015em; font-weight:400; color:#0B192F; z-index:10;"
    >Words kept still until the day<br>they are meant to arrive.</h1>

    <p
        style="position:absolute; left:4.40%; top:37.2%; width:40.2%; margin:0; font-family:'Actor', sans-serif; font-size:1.37cqi; line-height:1.48; font-weight:400; color:#4C4B48; z-index:10;"
    >Write a private letter to your future self or someone you love.<br>No account needed. Nobody can open it before delivery day.</p>

    <a
        href="{{ route('write') }}"
        data-primary-action
        style="position:absolute; left:4.74%; top:46.30%; width:11.47%; height:6.08%; display:inline-flex; align-items:center; justify-content:center; background:#081838; color:#F6F6F5; border-radius:7px; text-decoration:none; font-family:'Actor', sans-serif; font-size:1.25cqi; letter-spacing:0.01em; z-index:10;"
        class="hover:bg-[#122852] transition-colors"
    >Write a letter</a>

    <a
        href="#sample-preview"
        style="position:absolute; left:17.29%; top:46.30%; width:15.96%; height:6.08%; display:inline-flex; align-items:center; justify-content:center; background:rgba(248, 248, 240, 0.84); color:#142238; border:1.25px solid #4F5765; border-radius:7px; text-decoration:none; font-family:'Actor', sans-serif; font-size:1.25cqi; letter-spacing:0.01em; z-index:10;"
        class="hover:bg-[#EFECE0] transition-colors"
    >Read a sample letter</a>

    @foreach ($heroCards as $card)
        <x-stationery.paper-card
            :theme="$card['theme']"
            variant="hero"
            :position-style="$card['style']"
            click-expr="selectTheme('{{ $card['theme'] }}', true)"
        />
    @endforeach

    <div
        style="position:absolute; left:4.74%; top:calc(90.48% + 2px); width:90.10%; height:1.5px; background:#CFCFC4; z-index:10;"
        aria-hidden="true"
    ></div>

    <div
        style="position:absolute; left:34.16%; top:93.39%; width:31.26%; height:3.97%; display:flex; align-items:center; justify-content:center; gap:1.17cqi; font-family:'Actor', sans-serif; font-size:1.25cqi; color:#545450; z-index:10;"
    >
        <span>Write</span>
        <span aria-hidden="true" style="color:#A6A59E;">&middot;</span>
        <span>Confirm and seal</span>
        <span aria-hidden="true" style="color:#A6A59E;">&middot;</span>
        <span>Open on arrival</span>
    </div>
</section>

{{-- Mobile & Tablet First Viewport (<= 960px) --}}
<section class="df-mobile-hero relative overflow-hidden border-b border-[#DFDFD7]">
    <img
        src="/assets/plates/suminagashi-ink.png"
        alt=""
        aria-hidden="true"
        class="pointer-events-none absolute -top-4 -right-6 w-72 h-52 object-cover opacity-85"
        style="mask-image:radial-gradient(ellipse 80% 80% at 85% 25%, black 35%, transparent 95%); -webkit-mask-image:radial-gradient(ellipse 80% 80% at 85% 25%, black 35%, transparent 95%);"
    >

    <x-layout.mobile-header :sticky="false" />

    <div class="relative z-10 px-5 pt-10 pb-8">
        <h1 class="font-serif text-[2.15rem] leading-[1.15] tracking-[-0.015em] text-[#0B192F] max-w-[16ch]">
            Words kept still until the day they are meant to arrive.
        </h1>
        <p class="mt-4 text-[15.5px] leading-relaxed text-[#4C4B48] max-w-md">
            Write a private letter to your future self or someone you love. No account needed. Nobody can open it before delivery day.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <x-ui.button :href="route('write')" variant="primary" size="lg">Write a letter</x-ui.button>
            <x-ui.button href="#sample-preview" variant="secondary" size="lg">Read a sample letter</x-ui.button>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3">
            @foreach ($heroCards as $card)
                <x-stationery.paper-card
                    :theme="$card['theme']"
                    variant="compact"
                    click-expr="selectTheme('{{ $card['theme'] }}', true)"
                />
            @endforeach
        </div>

        <p class="mt-6 pt-4 border-t border-[#DFDFD7] text-center text-sm text-[#545450]">
            Write &middot; Confirm and seal &middot; Open on arrival
        </p>
    </div>
</section>
