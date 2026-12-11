@props([
    'greeting',
    'arrivedMeta' => 'Sample letter · Arrived Oct 14, 2029',
])

<section
    x-show="!deleted && (state === 'ready' || state === 'secret_phrase')"
    class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_14px_40px_rgba(14,25,44,0.08)]"
>
    <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">{{ $greeting }}</h1>
    <p class="mt-2 text-sm text-[#6E6E66]">{{ $arrivedMeta }}</p>
    <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
        Your letter has arrived. Press the wax seal below to open it.
    </p>

    <div class="mt-10 flex flex-col items-center">
        <button
            type="button"
            @click="breakSeal()"
            class="group relative w-64 h-44 rounded-xl bg-[#F6F5E6] border border-[#DDD9C8] flex flex-col items-center justify-center shadow-[0_10px_28px_rgba(14,25,44,0.10)] hover:shadow-[0_16px_36px_rgba(14,25,44,0.15)] transition-all cursor-pointer overflow-hidden"
            aria-label="Break the wax seal and open this letter"
        >
            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 256 176" fill="none" aria-hidden="true">
                <path d="M0 0 L128 96 L256 0" stroke="#D5D0BC" stroke-width="1.4"/>
                <path d="M0 176 L94 100 M256 176 L162 100" stroke="#E4E0CF" stroke-width="1.1"/>
            </svg>
            <img
                :src="paperTheme === 'botanical-sage' ? '/assets/plates/wax-seal-olive.png' : '/assets/plates/wax-seal-crimson.png'"
                alt="Hand-pressed wax seal"
                :class="breaking ? 'df-seal-breaking' : 'group-hover:scale-105 transition-transform duration-300'"
                class="relative z-10 w-20 h-20 object-contain"
            >
        </button>

        <x-ui.button type="button" variant="primary" size="xl" @click="breakSeal()" class="mt-7">
            Break the wax seal
        </x-ui.button>
    </div>
</section>
