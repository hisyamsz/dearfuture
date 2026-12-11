@props([
    'state',
    'themes',
    'openedLetter' => null,
    'senderIdentity' => null,
    'canDelete' => false,
    'deleteUrl' => null,
    'preferencesUrl' => null,
    'reportUrl' => null,
])

<section x-show="!deleted && state === 'opened'" x-cloak>
    <x-open.action-bar :themes="$themes" :show-theme-switcher="false" />

    @if (! empty($senderIdentity))
        <div class="mb-5 rounded-lg border border-[#DDD9C8] bg-[#FAF9F1] px-5 py-3 text-sm text-[#4C4B48]">
            From <strong class="font-medium text-[#0B192F]">{{ $senderIdentity['name'] }}</strong> ({{ $senderIdentity['email'] }})
        </div>
    @endif

    @if ($state === 'secret_phrase')
        <x-stationery.letter-sheet
            theme-expr="paperTheme"
            title-expr="decryptedLetter?.title || 'A sealed letter'"
            meta="Unlocked privately in your browser"
            heading-tag="h1"
            variant="reading"
        >
            <div
                class="df-letter-prose mt-8 space-y-5 font-serif text-[19px] leading-[1.86] max-w-[64ch]"
                x-html="decryptedLetter?.body || ''"
            ></div>

            <x-stationery.stacked-photo-collage
                photos-expr="activePhotos()"
                theme-expr="paperTheme"
                variant="reading"
                :interactive="true"
            />

            <x-stationery.snapshot-block
                theme-expr="paperTheme"
                mood-expr="decryptedLetter?.mood"
                mood-label="Mood when written"
                prompt-expr="decryptedLetter?.reflectionPrompt || ''"
                answer-expr="decryptedLetter?.reflectionAnswer"
                layout="grid"
            />
        </x-stationery.letter-sheet>
    @elseif (! empty($openedLetter))
        <x-stationery.letter-sheet
            theme-expr="paperTheme"
            :title="$openedLetter['title'] ?: 'A letter from the past'"
            :meta="'Written '.$openedLetter['writtenDate'].' · Arrived '.$openedLetter['arrivedDate']"
            heading-tag="h1"
            variant="reading"
        >
            <div class="df-letter-prose mt-8 space-y-5 font-serif text-[19px] leading-[1.86] max-w-[64ch]">
                {!! $openedLetter['bodyHtml'] !!}
            </div>

            <x-stationery.stacked-photo-collage
                photos-expr="activePhotos()"
                theme-expr="paperTheme"
                variant="reading"
                :interactive="true"
            />

            @if ($openedLetter['mood'] !== '' || $openedLetter['answer'] !== '')
                <x-stationery.snapshot-block
                    theme-expr="paperTheme"
                    :mood="$openedLetter['mood'] !== '' ? $openedLetter['mood'] : null"
                    mood-label="Mood when written"
                    :prompt="$openedLetter['prompt'] !== '' ? $openedLetter['prompt'] : null"
                    :answer="$openedLetter['answer'] !== '' ? $openedLetter['answer'] : null"
                    layout="grid"
                />
            @endif
        </x-stationery.letter-sheet>
    @endif

    <div class="no-print mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-[#DFDFD7]">
        @if (! empty($preferencesUrl) && ! empty($reportUrl))
            <div class="flex flex-wrap gap-5 text-sm text-[#6E6E66]">
                <a href="{{ $preferencesUrl }}" class="hover:text-[#0B192F] underline">Do not send me letters from DearFuture</a>
                <a href="{{ $reportUrl }}" class="hover:text-[#0B192F] underline">Report a concern</a>
            </div>
        @else
            <div></div>
        @endif

        @if (! empty($canDelete) && ! empty($deleteUrl))
            <x-ui.confirm-delete
                open-expr="confirmDelete"
                :action="$deleteUrl"
            />
        @endif
    </div>
</section>
