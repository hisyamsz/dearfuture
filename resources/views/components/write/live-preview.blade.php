<aside class="xl:col-span-5 xl:sticky xl:top-10" aria-label="Live letter preview">
    <div class="mb-3 flex items-center justify-between text-xs uppercase tracking-[0.12em] text-[#6E6E66]">
        <span>Live paper preview</span>
        <span class="tabular-nums" x-text="previewDateLabel()"></span>
    </div>

    <x-stationery.letter-sheet
        theme-expr="paperTheme"
        title-expr="letterTitle || 'Untitled letter'"
        meta-expr="recipientPreviewLabel()"
        heading-tag="h2"
        variant="preview"
    >
        <div class="df-letter-prose mt-6 font-serif text-[17px] leading-[1.82] min-h-[210px]">
            <div x-show="sanitizedPreviewHtml.trim().length > 0" x-html="sanitizedPreviewHtml"></div>
            <p x-show="sanitizedPreviewHtml.trim().length === 0" class="italic opacity-55">
                Start typing to see your letter on this paper.
            </p>
        </div>

        <x-stationery.stacked-photo-collage
            photos-expr="previewPhotos()"
            theme-expr="paperTheme"
            variant="preview"
            :interactive="false"
        />

        <x-slot:footer>
            <div
                class="mt-6 pt-4 border-t text-xs flex flex-wrap items-center justify-between gap-2"
                :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-75'"
            >
                <span x-show="mood" x-text="'Mood: ' + mood"></span>
                <span x-show="!mood">Sealed with DearFuture</span>
                <span x-show="useSecretPhrase" x-cloak>Protected with a secret phrase</span>
            </div>
        </x-slot:footer>
    </x-stationery.letter-sheet>
</aside>
