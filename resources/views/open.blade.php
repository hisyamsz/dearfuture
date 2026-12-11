@extends('layouts.public')

@section('title', 'Open your letter | DearFuture')

@section('content')
@php
    $isSampleView = (bool) ($isSample ?? true);
    $openerConfig = [
        'state' => $state,
        'theme' => $theme->value,
        'themes' => $themes,
        'role' => $role,
        'deliverAtIso' => $deliverAtIso,
        'lockedBundle' => $sealedBundle ?? null,
        'photos' => $letterPhotos ?? [],
        'lockedPhotos' => $lockedPhotos ?? [],
        'senderIdentity' => $senderIdentity ?? null,
        'exportSource' => $exportSource ?? null,
    ];

    $previewLinks = [
        ['state' => 'ready', 'url' => route('open', ['code' => 'sample-30th-birthday', 'theme' => $theme->value]), 'label' => 'Arrival day reveal'],
        ['state' => 'secret_phrase', 'url' => route('open', ['code' => 'sample-secret-phrase', 'theme' => $theme->value]), 'label' => 'Secret phrase lock'],
        ['state' => 'countdown', 'url' => route('open', ['code' => 'sample-countdown']), 'label' => 'Sealed countdown'],
        ['state' => 'surprise', 'url' => route('open', ['code' => 'sample-surprise']), 'label' => 'Surprise Date'],
    ];
@endphp

<div class="max-w-3xl mx-auto" x-data="letterOpener(@js($openerConfig))">
    @if ($isSampleView)
        {{-- Quiet sample state switcher for inspecting every arrival ritual state --}}
        <div class="no-print mb-8 pb-4 border-b border-[#DFDFD7] flex flex-wrap items-center justify-between gap-3 text-xs text-[#6E6E66]">
            <span>Preview letter states:</span>
            <div class="flex flex-wrap gap-2">
                @foreach ($previewLinks as $preview)
                    <a
                        href="{{ $preview['url'] }}"
                        class="px-2.5 py-1 rounded border no-underline transition-colors {{ $state === $preview['state'] ? 'border-[#081838] bg-[#081838] text-[#F6F6F5]' : 'border-[#C9C9BE] bg-[#FAF9F1] text-[#4C4B48] hover:border-[#081838]' }}"
                    >{{ $preview['label'] }}</a>
                @endforeach
            </div>
        </div>
    @endif

    <div x-show="deleted" x-cloak class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-10">
        <x-ui.empty-state
            title="This letter has been deleted forever."
            description="We deleted this saved letter and all of its private links."
        >
            <x-ui.button :href="route('write')" variant="primary" size="md">Write a new letter</x-ui.button>
        </x-ui.empty-state>
    </div>

    <p
        x-show="photoLoadError"
        x-cloak
        x-text="photoLoadError"
        role="status"
        class="no-print mb-5 rounded-lg bg-[#FBF4E9] border border-[#DFC9A6] px-4 py-3 text-sm text-[#543F24]"
    ></p>

    @if ($state === 'countdown')
        <x-open.countdown-display mode="countdown" />
    @elseif ($state === 'surprise')
        <x-open.countdown-display mode="surprise" />
    @elseif ($isEligibleForUnlock && $isSampleView && ! empty($sampleLetter))
        <x-open.wax-seal-control :greeting="$greeting" :arrived-meta="$sampleLetter['arrivedMeta']" />

        @if ($state === 'secret_phrase')
            <x-open.phrase-unlock-form :hint="$phraseHint" sample-phrase-note="sample phrase: cedar rain" />
        @endif

        <section x-show="!deleted && state === 'opened'" x-cloak>
            <x-open.action-bar :themes="$themes" />

            <x-stationery.letter-sheet
                theme-expr="paperTheme"
                :title="$sampleLetter['title']"
                :meta="$sampleLetter['meta']"
                heading-tag="h1"
                variant="reading"
            >
                <div class="df-letter-prose mt-8 space-y-5 font-serif text-[19px] leading-[1.86] max-w-[64ch]">
                    @foreach ($sampleLetter['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach

                    <blockquote
                        class="pl-5 border-l-2 italic opacity-90"
                        :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]' : 'border-current/35'"
                    >
                        "{{ $sampleLetter['quote'] }}"
                    </blockquote>

                    <p>{{ $sampleLetter['afterQuote'] }}</p>
                    <p class="pt-2">{{ $sampleLetter['closing'] }}<br>{{ $sampleLetter['signoff'] }}</p>
                </div>

                <x-stationery.snapshot-block
                    theme-expr="paperTheme"
                    :mood="$sampleLetter['mood']"
                    mood-label="Mood when written"
                    :prompt="$sampleLetter['prompt']"
                    :answer="$sampleLetter['answer']"
                    layout="grid"
                />
            </x-stationery.letter-sheet>

            <div class="no-print mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-[#DFDFD7]">
                <div class="flex flex-wrap gap-5 text-sm text-[#6E6E66]">
                    <a href="{{ route('preferences', ['code' => $code]) }}" class="hover:text-[#0B192F] underline">Do not send me letters from DearFuture</a>
                    <a href="{{ route('report', ['code' => $code]) }}" class="hover:text-[#0B192F] underline">Report a concern</a>
                </div>

                <x-ui.confirm-delete open-expr="confirmDelete" confirm-click="deleted = true" />
            </div>
        </section>
    @elseif ($isEligibleForUnlock && ! $isSampleView)
        <x-open.wax-seal-control
            :greeting="$greeting"
            :arrived-meta="! empty($openedLetter) ? 'Arrived '.$openedLetter['arrivedDate'] : 'Your sealed letter is ready to open'"
        />

        @if ($state === 'secret_phrase')
            <x-open.phrase-unlock-form :hint="$phraseHint" />
        @endif

        <x-open.opened-letter-view
            :state="$state"
            :themes="$themes"
            :opened-letter="$openedLetter"
            :sender-identity="$senderIdentity"
            :can-delete="$canDelete"
            :delete-url="$deleteUrl"
            :preferences-url="$preferencesUrl"
            :report-url="$reportUrl"
        />
    @endif

    <x-open.photo-lightbox />
</div>
@endsection
