@props([
    'hint' => null,
    'samplePhraseNote' => null,
])

<section
    x-show="!deleted && state === 'unlock_prompt'"
    x-cloak
    class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 max-w-lg mx-auto shadow-[0_12px_34px_rgba(14,25,44,0.08)]"
>
    <h1 class="font-serif text-3xl text-[#0B192F]">Enter your secret phrase</h1>
    <p class="mt-2.5 text-[15.5px] text-[#4C4B48] leading-relaxed">
        The writer locked this letter with a secret phrase. Your browser unlocks it locally on your device.
    </p>

    @if ($hint)
        <div class="mt-5 p-4 rounded-lg bg-[#F4F3E7] border border-[#DDD9C8] text-sm text-[#4C4B48]">
            <span class="block text-xs uppercase tracking-[0.12em] text-[#6E6E66]">Hint from the writer</span>
            <p class="mt-1 font-serif italic text-base text-[#0B192F]">
                "{{ $hint }}"
                @if ($samplePhraseNote)
                    <span class="not-italic text-xs text-[#767676]">({{ $samplePhraseNote }})</span>
                @endif
            </p>
        </div>
    @endif

    <form @submit.prevent="unlockWithPhrase()" class="mt-6 space-y-4">
        <div>
            <label for="unlock-phrase" class="block text-sm text-[#142238] mb-1.5">Secret phrase</label>
            <x-ui.input
                id="unlock-phrase"
                type="password"
                surface="nested"
                x-model="phraseInput"
                placeholder="Type your secret phrase"
            />
        </div>

        <p x-show="phraseError" x-cloak x-text="phraseError" class="text-sm text-[#8B292B]" role="alert"></p>

        <x-ui.button type="submit" variant="primary" size="lg" x-bind:disabled="unlocking" class="w-full">
            <span x-text="unlocking ? 'Unlocking letter...' : 'Unlock letter'">Unlock letter</span>
        </x-ui.button>
    </form>
</section>
