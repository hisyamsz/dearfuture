@props([
    'photosExpr' => '[]',
    'themeExpr' => "'classic-ivory'",
    'variant' => 'reading',
    'interactive' => true,
])

@php
    $isPreview = $variant === 'preview';
@endphp

<div
    x-show="({{ $photosExpr }}).length > 0"
    x-cloak
    class="{{ $isPreview ? 'mt-7 pt-5' : 'mt-10 pt-8' }} border-t"
    :class="{{ $themeExpr }} === 'midnight-ink' ? 'border-[#C7B27B]/30' : 'border-current/15'"
>
    <div class="flex items-center justify-between gap-3 {{ $isPreview ? 'mb-4' : 'mb-6' }}">
        <span
            class="text-xs uppercase tracking-[0.12em]"
            :style="{{ $themeExpr }} === 'midnight-ink' ? 'color:#C7B27B' : 'opacity:0.75'"
        >
            Keepsake photos
        </span>
        <span
            x-show="({{ $photosExpr }}).length > 1"
            class="text-xs tabular-nums"
            :style="{{ $themeExpr }} === 'midnight-ink' ? 'color:#CBD4DF' : 'opacity:0.7'"
            x-text="@if ($interactive) 'Photo ' + (activePhotoIndex + 1) + ' of ' + ({{ $photosExpr }}).length @else ({{ $photosExpr }}).length + ' stacked photos' @endif"
        ></span>
    </div>

    @if ($isPreview)
        <div class="relative mx-auto w-[210px] sm:w-[232px] h-[250px] sm:h-[268px] flex items-center justify-center">
            <template x-for="(photo, index) in {{ $photosExpr }}" :key="'preview-photo-' + index">
                <figure
                    class="df-photocard-frame absolute w-[178px] sm:w-[196px] p-2 pb-5 rounded-[6px] bg-[#FFFDF8] text-[#1C2634] border border-[#DDD8C8] select-none"
                    :style="
                        index === 0
                            ? 'z-index:30; transform: translate(0px, 0px) rotate(-1.5deg);'
                            : (index === 1
                                ? 'z-index:20; transform: translate(16px, 8px) rotate(4deg);'
                                : 'z-index:10; transform: translate(-15px, 13px) rotate(-4.5deg);')
                    "
                >
                    <div class="aspect-[4/3] w-full overflow-hidden rounded-[3px] bg-[#EAE7DC]">
                        <img
                            :src="photo.url"
                            :alt="photo.caption || ('Letter photo ' + (index + 1))"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <figcaption
                        class="mt-2 font-serif text-[12px] leading-snug text-[#4C4B48] truncate min-h-[16px]"
                        x-text="photo.caption || 'Keepsake #' + (index + 1)"
                    ></figcaption>
                </figure>
            </template>
        </div>
    @else
        <div class="flex flex-col items-center">
            <div
                class="relative w-full max-w-[360px] sm:max-w-[400px] h-[330px] sm:h-[372px] flex items-center justify-center"
                role="region"
                aria-label="Stacked photo collage"
            >
                <template x-for="(photo, index) in {{ $photosExpr }}" :key="'stack-photo-' + index">
                    <button
                        type="button"
                        @click="selectStackedPhoto(index)"
                        class="df-photocard-frame group absolute w-[264px] sm:w-[308px] p-3 pb-7 rounded-[7px] bg-[#FFFDF8] text-[#1C2634] border border-[#DDD8C8] text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#081838]"
                        :style="stackedCardStyle(index, ({{ $photosExpr }}).length)"
                        :aria-label="
                            index === activePhotoIndex
                                ? ('Open full photo ' + (index + 1) + (photo.caption ? ': ' + photo.caption : ''))
                                : ('Bring photo ' + (index + 1) + ' to the front')
                        "
                    >
                        <div class="aspect-[4/3] w-full overflow-hidden rounded-[3px] bg-[#EAE7DC]">
                            <img
                                :src="photo.url"
                                :alt="photo.caption || ('Letter photo ' + (index + 1))"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
                            >
                        </div>

                        <div class="mt-3 flex items-start justify-between gap-2 min-h-[24px]">
                            <p
                                class="font-serif text-[14px] leading-snug text-[#2D2F33] line-clamp-2"
                                x-text="photo.caption || ('Photo ' + (index + 1))"
                            ></p>
                            <span
                                x-show="index === activePhotoIndex"
                                class="shrink-0 text-[11px] uppercase tracking-[0.08em] text-[#767676] pt-0.5"
                            >Open</span>
                        </div>
                    </button>
                </template>
            </div>

            <div class="no-print mt-4 flex flex-wrap items-center justify-center gap-2.5 text-xs">
                <template x-if="({{ $photosExpr }}).length > 1">
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="stepStackedPhoto(-1)"
                            class="px-3 py-1.5 rounded-md border transition-colors cursor-pointer"
                            :class="{{ $themeExpr }} === 'midnight-ink'
                                ? 'border-[#C7B27B]/45 bg-[#1B2A3A] text-[#F2F4F4] hover:border-[#C7B27B]'
                                : 'border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838]'"
                        >Previous photo</button>

                        <button
                            type="button"
                            @click="stepStackedPhoto(1)"
                            class="px-3 py-1.5 rounded-md border transition-colors cursor-pointer"
                            :class="{{ $themeExpr }} === 'midnight-ink'
                                ? 'border-[#C7B27B]/45 bg-[#1B2A3A] text-[#F2F4F4] hover:border-[#C7B27B]'
                                : 'border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838]'"
                        >Next photo</button>
                    </div>
                </template>

                <button
                    type="button"
                    @click="openPhotoLightbox(activePhotoIndex)"
                    class="px-3 py-1.5 rounded-md border transition-colors cursor-pointer"
                    :class="{{ $themeExpr }} === 'midnight-ink'
                        ? 'border-[#C7B27B]/45 bg-[#1B2A3A] text-[#C7B27B] hover:border-[#C7B27B]'
                        : 'border-[#C9C9BE] bg-[#FAF9F1] text-[#4C4B48] hover:border-[#081838] hover:text-[#0B192F]'"
                >View full photo</button>
            </div>
        </div>
    @endif
</div>
