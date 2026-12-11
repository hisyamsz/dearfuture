@props([
    'themes',
    'moods',
])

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

    <x-write.photo-uploader />

    <x-write.secret-phrase-panel />
</div>
