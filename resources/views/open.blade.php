@extends('layouts.public')

@section('title', 'Open your letter — DearFuture')

@section('content')
<div
    class="max-w-3xl mx-auto"
    x-data="{
        state: '{{ $state }}',
        paperTheme: '{{ $theme }}',
        role: '{{ $role }}',
        breaking: false,
        opened: false,
        needsPhrase: {{ $state === 'secret_phrase' ? 'true' : 'false' }},
        phraseInput: '',
        phraseError: '',
        confirmDelete: false,
        deleted: false,
        countdownText: '',
        targetIso: '{{ $deliverAtIso }}',
        init() {
            this.updateCountdown();
            setInterval(() => this.updateCountdown(), 1000);
        },
        updateCountdown() {
            const diff = Math.max(0, new Date(this.targetIso).getTime() - Date.now());
            const days = Math.floor(diff / 86400000);
            const years = Math.floor(days / 365);
            const remDays = days % 365;
            const hrs = Math.floor((diff % 86400000) / 3600000);
            const mins = Math.floor((diff % 3600000) / 60000);
            this.countdownText = `${years} years, ${remDays} days, ${hrs} hours, ${mins} minutes`;
        },
        breakSeal() {
            if (this.breaking) return;
            this.breaking = true;
            setTimeout(() => {
                if (this.needsPhrase) {
                    this.state = 'unlock_prompt';
                } else {
                    this.opened = true;
                    this.state = 'opened';
                }
                this.breaking = false;
            }, 680);
        },
        unlockWithPhrase() {
            if (this.phraseInput.trim().toLowerCase() === 'cedar rain') {
                this.phraseError = '';
                this.opened = true;
                this.state = 'opened';
            } else {
                this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
            }
        }
    }"
>
    {{-- Quiet demo state bar so reviewers can inspect every arrival state in one click --}}
    <div class="no-print mb-8 pb-4 border-b border-[#DFDFD7] flex flex-wrap items-center justify-between gap-3 text-xs text-[#6E6E66]">
        <span>Preview letter states:</span>
        <div class="flex flex-wrap gap-2">
            <a href="/open/sample-30th-birthday?theme={{ $theme }}" class="px-2.5 py-1 rounded border {{ $state === 'ready' ? 'border-[#081838] bg-[#081838] text-[#F6F6F5]' : 'border-[#C9C9BE] text-[#4C4B48]' }} no-underline">Arrival day reveal</a>
            <a href="/open/sample-secret-phrase?theme={{ $theme }}" class="px-2.5 py-1 rounded border {{ $state === 'secret_phrase' ? 'border-[#081838] bg-[#081838] text-[#F6F6F5]' : 'border-[#C9C9BE] text-[#4C4B48]' }} no-underline">Secret phrase lock</a>
            <a href="/open/sample-countdown" class="px-2.5 py-1 rounded border {{ $state === 'countdown' ? 'border-[#081838] bg-[#081838] text-[#F6F6F5]' : 'border-[#C9C9BE] text-[#4C4B48]' }} no-underline">Sealed countdown</a>
            <a href="/open/sample-surprise" class="px-2.5 py-1 rounded border {{ $state === 'surprise' ? 'border-[#081838] bg-[#081838] text-[#F6F6F5]' : 'border-[#C9C9BE] text-[#4C4B48]' }} no-underline">Surprise Date</a>
        </div>
    </div>

    {{-- Deleted confirmation state --}}
    <div x-show="deleted" x-cloak class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-10 text-center space-y-4">
        <h1 class="font-serif text-3xl text-[#0B192F]">This letter has been deleted forever.</h1>
        <p class="text-[15.5px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            The saved letter and all of its private links have been permanently removed.
        </p>
        <div class="pt-2">
            <a href="/write" class="inline-flex px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-sm no-underline">Write a new letter</a>
        </div>
    </div>

    {{-- STATE A: Early Visit — Live Countdown (Zero letter contents sent) --}}
    <section x-show="!deleted && state === 'countdown'" x-cloak class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
        <div class="w-48 h-32 mx-auto rounded-lg bg-[#F6F5E6] border border-[#DDD9C8] relative flex items-center justify-center shadow-inner overflow-hidden">
            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 192 128" fill="none" aria-hidden="true"><path d="M0 0 L96 68 L192 0" stroke="#D8D3C0" stroke-width="1.25"/></svg>
            <img src="/assets/plates/wax-seal-crimson.png" alt="Sealed crimson wax stamp" class="relative z-10 w-14 h-14 object-contain">
        </div>

        <h1 class="mt-8 font-serif text-3xl sm:text-4xl text-[#0B192F]">This letter is still sealed</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            Nothing inside can be opened or read until its scheduled arrival day. Come back when the seal is ready to break.
        </p>

        <div class="mt-8 inline-block px-6 py-4 rounded-lg bg-[#F4F3E7] border border-[#DDD9C8]">
            <span class="block text-xs uppercase tracking-[0.14em] text-[#6E6E66]">Arriving in</span>
            <span class="mt-1 block font-serif text-xl sm:text-2xl text-[#0B192F] tabular-nums" x-text="countdownText"></span>
        </div>
    </section>

    {{-- STATE B: Early Visit — Surprise Date (Hides countdown and exact date) --}}
    <section x-show="!deleted && state === 'surprise'" x-cloak class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
        <div class="w-48 h-32 mx-auto rounded-lg bg-[#D8DDCC] border border-[#B2BDA8] relative flex items-center justify-center shadow-inner overflow-hidden">
            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 192 128" fill="none" aria-hidden="true"><path d="M0 0 L96 68 L192 0" stroke="#9EAB93" stroke-width="1.25"/></svg>
            <img src="/assets/plates/wax-seal-olive.png" alt="Sealed olive wax stamp" class="relative z-10 w-14 h-14 object-contain">
        </div>

        <h1 class="mt-8 font-serif text-3xl sm:text-4xl text-[#0B192F]">Sealed until a surprise day ahead</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            This letter was sealed with a Surprise Date window. Its exact arrival day stays completely hidden until the morning it lands in your inbox.
        </p>
    </section>

    {{-- STATE C: Arrival Day — Interactive Wax-Seal Opening Control --}}
    <section x-show="!deleted && (state === 'ready' || state === 'secret_phrase')" class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-14 text-center shadow-[0_14px_40px_rgba(14,25,44,0.08)]">
        <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">{{ $greeting }}</h1>
        <p class="mt-2 text-sm text-[#6E6E66]">Sample letter &middot; Arrived Oct 14, 2029</p>
        <p class="mt-3 text-[16px] text-[#4C4B48] max-w-md mx-auto leading-relaxed">
            The waiting is over. Press the wax seal below whenever you have a quiet moment to read.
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

            <button
                type="button"
                @click="breakSeal()"
                class="mt-7 inline-flex items-center justify-center px-7 py-3.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15.5px] hover:bg-[#132952] transition-colors cursor-pointer"
            >Break the wax seal</button>
        </div>
    </section>

    {{-- STATE D: Secret Phrase Prompt --}}
    <section x-show="!deleted && state === 'unlock_prompt'" x-cloak class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 max-w-lg mx-auto shadow-[0_12px_34px_rgba(14,25,44,0.08)]">
        <h1 class="font-serif text-3xl text-[#0B192F]">Enter your secret phrase</h1>
        <p class="mt-2.5 text-[15.5px] text-[#4C4B48] leading-relaxed">
            This letter was locked with a personal phrase. Unlocking happens privately right here in your browser.
        </p>

        <div class="mt-5 p-4 rounded-lg bg-[#F4F3E7] border border-[#DDD9C8] text-sm text-[#4C4B48]">
            <span class="block text-xs uppercase tracking-[0.12em] text-[#6E6E66]">Hint from the writer</span>
            <p class="mt-1 font-serif italic text-base text-[#0B192F]">&ldquo;What the balcony smelled like right before dusk&rdquo; <span class="not-italic text-xs text-[#767676]">(demo phrase: cedar rain)</span></p>
        </div>

        <form @submit.prevent="unlockWithPhrase()" class="mt-6 space-y-4">
            <div>
                <label for="unlock-phrase" class="block text-sm text-[#142238] mb-1.5">Secret phrase</label>
                <input
                    id="unlock-phrase"
                    type="password"
                    x-model="phraseInput"
                    placeholder="Type your secret phrase"
                    class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                >
            </div>

            <p x-show="phraseError" x-text="phraseError" class="text-sm text-[#8B292B]" role="alert"></p>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] hover:bg-[#132952] cursor-pointer"
            >Unlock letter</button>
        </form>
    </section>

    {{-- STATE E: Opened Letter Reader (All 4 paper themes + Today's snapshot + Print/PDF + Sender delete) --}}
    <section x-show="!deleted && state === 'opened'" x-cloak>
        <div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-1.5" aria-label="Preview paper theme">
                <template x-for="t in [
                    { id: 'classic-ivory', label: 'Classic Ivory' },
                    { id: 'midnight-ink', label: 'Midnight Ink' },
                    { id: 'botanical-sage', label: 'Botanical Sage' },
                    { id: 'vintage-postcard', label: 'Vintage Postcard' }
                ]" :key="t.id">
                    <button
                        type="button"
                        @click="paperTheme = t.id"
                        :class="paperTheme === t.id ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]' : 'bg-[#FAF9F1] text-[#4C4B48] border-[#C9C9BE]'"
                        class="px-3 py-1 rounded text-xs border cursor-pointer"
                        x-text="t.label"
                    ></button>
                </template>
            </div>

            <button
                type="button"
                @click="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-[7px] border border-[#4F5765] bg-[#FAF9F1] text-sm text-[#142238] hover:bg-[#EFECE0] cursor-pointer"
            >Print or Save as PDF</button>
        </div>

        <article
            class="df-letter-sheet rounded-xl p-8 sm:p-14 relative overflow-hidden shadow-[0_18px_46px_rgba(14,25,44,0.10)]"
            :class="{
                'bg-[#F6F5E6] text-[#1C2634] border border-[#DDD9C8]': paperTheme === 'classic-ivory',
                'bg-[#243547] text-[#F2F4F4] border border-[#3E5369]': paperTheme === 'midnight-ink',
                'bg-[#D7DCCC] text-[#1F2D1D] border border-[#B0BCAA]': paperTheme === 'botanical-sage',
                'bg-[#F1E5D1] text-[#27271D] border border-[#D4C4A8]': paperTheme === 'vintage-postcard'
            }"
        >
            <div x-show="paperTheme === 'midnight-ink'" class="pointer-events-none absolute inset-4 border border-[#C7B27B]/45 rounded-md"></div>
            <img x-show="paperTheme === 'botanical-sage'" src="/assets/plates/sage-botanical-frame.png" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-50">
            <div x-show="paperTheme === 'vintage-postcard'" class="pointer-events-none absolute inset-4 border border-[#B8A78B]/70 rounded-sm"></div>

            <div class="relative z-10">
                <header class="flex flex-wrap items-start justify-between gap-4 pb-7 border-b"
                    :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]/30' : 'border-current/15'">
                    <div>
                        <h1 class="font-serif text-3xl sm:text-4xl leading-snug">To me on my 30th birthday</h1>
                        <p
                            class="mt-2 text-xs uppercase tracking-[0.14em]"
                            :class="paperTheme === 'vintage-postcard' ? 'font-mono' : 'font-sans'"
                            :style="paperTheme === 'midnight-ink' ? 'color:#C7B27B' : 'opacity:0.72'"
                        >Sample letter &middot; Written Oct 14, 2026 &middot; Opened Oct 14, 2029</p>
                    </div>

                    <img x-show="paperTheme === 'classic-ivory' || paperTheme === 'midnight-ink'" src="/assets/plates/wax-seal-crimson.png" alt="" class="w-14 h-14 object-contain shrink-0">
                    <img x-show="paperTheme === 'botanical-sage'" src="/assets/plates/wax-seal-olive.png" alt="" class="w-14 h-14 object-contain shrink-0">
                    <img x-show="paperTheme === 'vintage-postcard'" src="/assets/plates/postcard-stamp.png" alt="" class="w-28 h-16 object-contain shrink-0">
                </header>

                <div class="mt-8 space-y-5 font-serif text-[19px] leading-[1.86] max-w-[64ch]">
                    <p>Dear future me,</p>
                    <p>
                        I am writing this on a quiet Sunday evening with rain tapping against the window, wondering which rooms feel like home to you now. Right now everything feels slightly unfinished — the new city, the half-unpacked bookshelves, the big choices still waiting for an answer.
                    </p>
                    <blockquote class="pl-5 border-l-2 italic opacity-90" :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]' : 'border-current/35'">
                        &ldquo;Remember how small the worries from three years ago look today. Be just as gentle with yourself tonight.&rdquo;
                    </blockquote>
                    <p>
                        I hope you kept the Sunday morning walks by the water, called the people who matter without waiting for an occasion, and still pause long enough to notice a good cup of coffee. Whatever happened between then and now, you were doing the best you could with what you knew.
                    </p>
                    <p class="pt-2">With warmth,<br>Your younger self</p>
                </div>

                {{-- Today's Snapshot --}}
                <div class="mt-10 pt-7 border-t grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm"
                    :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-85'">
                    <div>
                        <span class="block text-xs uppercase tracking-[0.12em] opacity-75">Today&rsquo;s snapshot</span>
                        <p class="mt-1.5 text-base">Mood when written: <strong class="font-normal underline decoration-current/30">Reflective</strong></p>
                    </div>
                    <div>
                        <span class="block text-xs opacity-75">What is one thing you hope you never forget about today?</span>
                        <p class="mt-1.5 font-serif italic text-base">&ldquo;The smell of cedar and rain on the balcony right before dusk.&rdquo;</p>
                    </div>
                </div>
            </div>
        </article>

        {{-- Sender permanent delete control + recipient safety links --}}
        <div class="no-print mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-[#DFDFD7]">
            <div class="flex flex-wrap gap-5 text-sm text-[#6E6E66]">
                <a href="/preferences/{{ $code }}" class="hover:text-[#0B192F] underline">Do not send me letters from DearFuture</a>
                <a href="/report/{{ $code }}" class="hover:text-[#0B192F] underline">Report a concern</a>
            </div>

            <div>
                <button
                    type="button"
                    x-show="!confirmDelete"
                    @click="confirmDelete = true"
                    class="px-4 py-2 rounded-md border border-[#C6999A] text-sm text-[#8B292B] hover:bg-[#FDF5F4] cursor-pointer"
                >Delete this letter forever</button>

                <div x-show="confirmDelete" x-cloak class="flex items-center gap-2">
                    <span class="text-xs text-[#8B292B]">Remove permanently?</span>
                    <button type="button" @click="deleted = true" class="px-3.5 py-1.5 rounded bg-[#8B292B] text-white text-xs cursor-pointer">Yes, delete forever</button>
                    <button type="button" @click="confirmDelete = false" class="px-3 py-1.5 rounded border border-[#C9C9BE] text-xs text-[#4C4B48] cursor-pointer">Keep it</button>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
