<div
    x-show="lightboxOpen && activePhotos().length > 0"
    x-cloak
    @keydown.escape.window="closePhotoLightbox()"
    @keydown.arrow-left.window="if (lightboxOpen) stepLightbox(-1)"
    @keydown.arrow-right.window="if (lightboxOpen) stepLightbox(1)"
    role="dialog"
    aria-modal="true"
    aria-label="Full photo view"
    class="no-print fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8 bg-[#0B192F]/82"
    @click.self="closePhotoLightbox()"
>
    <div class="relative w-full max-w-2xl rounded-xl bg-[#FFFDF8] border border-[#DDD8C8] p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-3">
            <span
                class="text-xs uppercase tracking-[0.12em] text-[#6E6E66] tabular-nums"
                x-text="'Photo ' + (lightboxIndex + 1) + ' of ' + activePhotos().length"
            ></span>
            <button
                type="button"
                @click="closePhotoLightbox()"
                class="px-3 py-1 rounded-md border border-[#C9C9BE] bg-[#FAF9F1] text-xs text-[#142238] hover:border-[#081838] cursor-pointer"
            >Close</button>
        </div>

        <div class="rounded-md overflow-hidden bg-[#EAE7DC] flex items-center justify-center max-h-[68vh]">
            <img
                :src="currentLightboxPhoto()?.url || ''"
                :alt="currentLightboxPhoto()?.caption || ('Photo ' + (lightboxIndex + 1))"
                class="max-h-[68vh] w-auto max-w-full object-contain"
            >
        </div>

        <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p
                class="font-serif text-[16px] text-[#1C2634] leading-snug"
                x-text="currentLightboxPhoto()?.caption || ''"
            ></p>

            <div x-show="activePhotos().length > 1" class="flex items-center gap-2 shrink-0">
                <button
                    type="button"
                    @click="stepLightbox(-1)"
                    class="px-3 py-1.5 rounded-md border border-[#C9C9BE] bg-[#FAF9F1] text-xs text-[#142238] hover:border-[#081838] cursor-pointer"
                >Previous</button>
                <button
                    type="button"
                    @click="stepLightbox(1)"
                    class="px-3 py-1.5 rounded-md border border-[#C9C9BE] bg-[#FAF9F1] text-xs text-[#142238] hover:border-[#081838] cursor-pointer"
                >Next</button>
            </div>
        </div>
    </div>
</div>
