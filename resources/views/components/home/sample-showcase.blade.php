@props([
    'themes',
    'sampleLetter',
])

<section id="sample-preview" class="relative z-10 max-w-5xl mx-auto py-20 lg:py-28 border-b border-[#DFDFD7]">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <h2 class="font-serif text-3xl sm:text-4xl text-[#0B192F] leading-tight">
                Four paper styles for your letter
            </h2>
            <p class="mt-3 text-[16px] text-[#4C4B48] max-w-xl leading-relaxed">
                Pick how your letter will look on arrival day. The example below lets you preview each paper style and seal before you write.
            </p>
        </div>

        <x-stationery.theme-selector
            model="activeTheme"
            variant="tabs"
            :themes="$themes"
            class="lg:flex-nowrap shrink-0"
        />
    </div>

    <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <x-stationery.letter-sheet
            class="lg:col-span-8"
            theme-expr="activeTheme"
            :title="$sampleLetter['title']"
            :meta="'Sample letter · Written Oct 14, 2026 · Opens Oct 14, 2029'"
            heading-tag="h3"
            variant="sample"
        >
            <div class="mt-7 space-y-4 font-serif text-[18px] leading-[1.82] max-w-[62ch]">
                @foreach ($sampleLetter['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

                <blockquote
                    class="pl-5 border-l-2 italic opacity-90"
                    :class="activeTheme === 'midnight-ink' ? 'border-[#C7B27B]' : 'border-current/35'"
                >
                    "{{ $sampleLetter['quote'] }}"
                </blockquote>

                <p>
                    I hope you kept the Sunday walks by the water and still call the people who matter without waiting for a holiday.
                </p>
            </div>

            <x-stationery.snapshot-block
                theme-expr="activeTheme"
                :mood="$sampleLetter['mood']"
                :prompt="$sampleLetter['prompt']"
                :answer="$sampleLetter['answer']"
            />
        </x-stationery.letter-sheet>

        <div class="lg:col-span-4 space-y-6 lg:pt-2">
            <div class="pb-6 border-b border-[#DFDFD7]">
                <h3 class="font-serif text-xl text-[#0B192F]" x-text="activeThemeLabel()"></h3>
                <p class="mt-2 text-[15px] text-[#4C4B48] leading-relaxed" x-text="activeThemeDescription()"></p>
            </div>

            <div class="space-y-3">
                <a
                    :href="'{{ route('write') }}?theme=' + activeTheme"
                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline hover:bg-[#122852] transition-colors"
                >Write on this paper</a>
                <a
                    :href="'{{ route('open', ['code' => 'sample-30th-birthday']) }}?theme=' + activeTheme"
                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded-[7px] border border-[#4F5765] bg-[#FAF9F1] text-[#142238] text-[15px] no-underline hover:bg-[#EFECE0] transition-colors"
                >Try the wax-seal opening</a>
            </div>

            <p class="text-sm text-[#6A6A63] leading-relaxed">
                Delivered letters stay open at their private link so you can read them again or save a copy as an image.
            </p>
        </div>
    </div>
</section>
