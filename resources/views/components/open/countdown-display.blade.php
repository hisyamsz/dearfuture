@props([
    'mode' => 'countdown',
])

@if ($mode === 'surprise')
    <section
        x-show="!deleted && state === 'surprise'"
        x-cloak
        class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_12px_34px_rgba(14,25,44,0.07)]"
    >
        <x-open.sealed-envelope variant="sage" />

        <h1 class="mt-8 font-serif text-3xl sm:text-4xl text-[#0B192F]">Sealed until a surprise day ahead</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            This letter uses a Surprise Date window. The exact arrival date stays hidden until the morning the delivery email arrives.
        </p>
    </section>
@else
    <section
        x-show="!deleted && state === 'countdown'"
        x-cloak
        class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_12px_34px_rgba(14,25,44,0.07)]"
    >
        <x-open.sealed-envelope variant="ivory" />

        <h1 class="mt-8 font-serif text-3xl sm:text-4xl text-[#0B192F]">This letter is still sealed</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            Nobody can open or read this letter before its scheduled arrival day. Come back when the date arrives.
        </p>

        <div class="mt-8 inline-block px-6 py-4 rounded-lg bg-[#F4F3E7] border border-[#DDD9C8]">
            <span class="block text-xs uppercase tracking-[0.14em] text-[#6E6E66]">Arriving in</span>
            <span class="mt-1 block font-serif text-xl sm:text-2xl text-[#0B192F] tabular-nums" x-text="countdownText"></span>
        </div>
    </section>
@endif
