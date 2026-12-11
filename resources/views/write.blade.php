@extends('layouts.public')

@section('title', 'Write a letter | DearFuture')

@section('content')
@php
    $composerConfig = [
        'recipientMode' => old('recipient_mode', 'myself'),
        'senderEmail' => old('sender_email', ''),
        'senderName' => old('sender_name', ''),
        'recipientEmail' => old('recipient_email', ''),
        'recipientName' => old('recipient_name', ''),
        'letterTitle' => old('letter_title', ''),
        'letterBody' => old('letter_body', ''),
        'paperTheme' => old('paper_theme', $selectedTheme),
        'themes' => $themes,
        'scheduleMode' => old('schedule_mode', 'exact'),
        'deliverDate' => old('deliver_date', $defaultDate),
        'surpriseWindow' => old('surprise_window', $surpriseWindows[1] ?? 'Between 6 and 12 months from today'),
        'deliveryHour' => old('delivery_hour', '08:00'),
        'timezone' => old('timezone', ''),
        'mood' => old('mood', ''),
        'prompts' => $reflectionPrompts,
        'reflectionAnswer' => old('reflection_answer', ''),
        'useSecretPhrase' => (bool) old('use_secret_phrase', false),
        'secretHint' => old('secret_phrase_hint', ''),
    ];
@endphp

<div class="max-w-6xl mx-auto" x-data="letterComposer(@js($composerConfig))">
    @if ($maintenanceMode ?? false)
        <section class="max-w-2xl rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-2xl sm:text-3xl text-[#0B192F]">Writing is paused for a short moment</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                DearFuture is taking a brief pause for upkeep. Already-sealed letters remain safe and will arrive on schedule. Please check back soon to write a new letter.
            </p>
        </section>
    @else
    <div class="mb-10 max-w-2xl">
        <h1 class="font-serif text-3xl sm:text-[2.6rem] leading-[1.15] text-[#0B192F]">Write a letter</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
            Take your time. Once you confirm your email, your letter stays sealed and unread until the day you choose.
        </p>
    </div>
    @if ($errors->any())
        <x-ui.alert variant="error" title="Please check a few details before sealing your letter:" class="mb-8">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-10 items-start">
        <form
            x-ref="form"
            method="POST"
            action="{{ route('write.store') }}"
            @submit="handleSubmit"
            class="xl:col-span-7 space-y-8"
        >
            @csrf
            {{-- Local anti-spam honeypot & timing check when Turnstile keys are absent --}}
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
            <input type="hidden" name="form_started_at" value="{{ $formStartedAt ?? '' }}">
            <input type="hidden" name="locked_body" x-ref="lockedBody">
            <input type="hidden" name="locked_salt" x-ref="lockedSalt">
            <input type="hidden" name="locked_iv" x-ref="lockedIv">
            <input type="hidden" name="paper_theme" :value="paperTheme">
            <input type="hidden" name="schedule_mode" :value="scheduleMode">
            <input type="hidden" name="mood" :value="mood">
            <input type="hidden" name="reflection_prompt" :value="currentPrompt()">
            <input type="hidden" name="use_secret_phrase" :value="useSecretPhrase ? 1 : 0">
            <textarea name="letter_body" x-ref="plainBodyInput" x-model="letterBody" class="hidden"></textarea>

            <x-write.recipient-toggle />
            <x-write.rich-editor />
            <x-write.schedule-picker
                :min-date="$minDate"
                :max-date="$maxDate"
                :delivery-hours="$deliveryHours"
                :surprise-windows="$surpriseWindows"
            />

            <div class="space-y-3">
                <x-ui.collapsible-panel title="Letter title" subtitle="Optional" open-expr="openTitle">
                    <label for="letter_title" class="block text-sm text-[#142238] mb-1.5">Short heading</label>
                    <x-ui.input
                        id="letter_title"
                        name="letter_title"
                        surface="nested"
                        x-model="letterTitle"
                        placeholder="To me on my 30th birthday"
                    />
                </x-ui.collapsible-panel>

                <x-ui.collapsible-panel
                    title="Paper style"
                    subtitle-expr="currentThemeLabel()"
                    open-expr="openPaper"
                    action-closed="Change"
                >
                    <x-stationery.theme-selector model="paperTheme" variant="swatches" :themes="$themes" />
                </x-ui.collapsible-panel>

                <x-ui.collapsible-panel
                    title="Today's snapshot"
                    subtitle="Optional mood & reflection"
                    open-expr="openSnapshot"
                >
                    <div class="space-y-5">
                        <div>
                            <span class="block text-sm text-[#142238] mb-2">How does today feel?</span>
                            <x-stationery.mood-chips model="mood" :moods="$moods" />
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                <label for="reflection_answer" class="text-sm text-[#142238]" x-text="currentPrompt()"></label>
                                <button
                                    type="button"
                                    @click="nextPrompt()"
                                    class="text-xs text-[#5A5E66] underline hover:text-[#0B192F] shrink-0 cursor-pointer"
                                >Try another prompt</button>
                            </div>
                            <textarea
                                id="reflection_answer"
                                name="reflection_answer"
                                rows="2"
                                x-model="reflectionAnswer"
                                placeholder="Write a quick memory from today..."
                                class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                            ></textarea>
                        </div>
                    </div>
                </x-ui.collapsible-panel>

                <x-write.secret-phrase-panel />
            </div>

            @if (! empty($turnstileSiteKey))
                <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}"></div>
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
            @endif

            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-xs text-[#6E6E66] max-w-sm leading-relaxed">
                    We will email a confirmation link to your address. Your letter seals once you click that link.
                </p>
                <x-ui.button type="submit" variant="primary" size="xl" x-bind:disabled="locking" class="shrink-0">
                    <span x-text="locking ? 'Sealing your letter...' : 'Send confirmation link'">Send confirmation link</span>
                </x-ui.button>
            </div>
        </form>

        <x-write.live-preview />
    </div>
    @endif
</div>
@endsection
