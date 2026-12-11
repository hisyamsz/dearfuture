<x-ui.collapsible-panel
    title="Add photos"
    subtitle-expr="photoSummaryLabel()"
    open-expr="openPhotos"
    action-closed="Add"
>
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-sm text-[#4C4B48] leading-relaxed">
                Slip up to 3 photos into your letter (JPG, PNG, or WebP, 10 MB total). They stay sealed until arrival day and appear as a stacked photocard collage.
            </p>
            <button
                type="button"
                @click="$refs.photoPicker.click()"
                :disabled="photos.length >= maxPhotos"
                class="shrink-0 px-3.5 py-2 rounded-md border border-[#4F5765] bg-[#FAF9F1] text-sm text-[#142238] hover:bg-[#EFECE0] disabled:opacity-45 disabled:cursor-not-allowed transition-colors cursor-pointer"
            >
                Choose photos
            </button>
        </div>

        {{-- Picker input (staging) + form submission inputs synced via DataTransfer --}}
        <input
            type="file"
            x-ref="photoPicker"
            accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
            multiple
            @change="addPhotos($event)"
            class="hidden"
        >
        <input type="file" name="photos[]" x-ref="photoInput" multiple class="hidden">
        <input type="file" name="locked_photos[]" x-ref="lockedPhotosInput" multiple class="hidden">
        <template x-for="(iv, ivIndex) in lockedPhotoIvs" :key="'locked-iv-' + ivIndex">
            <input type="hidden" name="locked_photo_ivs[]" :value="iv">
        </template>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs text-[#6E6E66] tabular-nums">
                <span x-text="photos.length + ' of ' + maxPhotos + ' photos selected'"></span>
                <span x-text="formatBytes(totalPhotoBytes()) + ' / ' + formatBytes(maxTotalBytes) + ' used'"></span>
            </div>
            <div class="h-1.5 w-full rounded-full bg-[#E4E4DC] overflow-hidden" aria-hidden="true">
                <div
                    class="h-full rounded-full transition-all duration-300"
                    :class="totalPhotoBytes() > maxTotalBytes ? 'bg-[#8B292B]' : 'bg-[#081838]'"
                    :style="'width: ' + Math.min(100, Math.round((totalPhotoBytes() / maxTotalBytes) * 100)) + '%'"
                ></div>
            </div>
        </div>

        <p
            x-show="photoError"
            x-cloak
            x-text="photoError"
            role="alert"
            class="text-sm text-[#8B292B]"
        ></p>

        <p
            x-show="useSecretPhrase && photos.length > 0"
            x-cloak
            class="rounded-md bg-[#FBF4E9] border border-[#DFC9A6] px-3.5 py-2.5 text-xs text-[#543F24] leading-relaxed"
        >
            Your photos and captions will be locked with your secret phrase right in this browser before sending.
        </p>

        <div x-show="photos.length > 0" x-cloak class="space-y-3">
            <template x-for="(photo, index) in photos" :key="photo.id">
                <div class="rounded-lg bg-[#F4F3E7] border border-[#D8D7CD] p-3.5 flex flex-col sm:flex-row gap-3.5 items-start">
                    <div class="w-20 h-20 rounded-md overflow-hidden border border-[#DDD9C8] bg-[#FAF9F1] shrink-0">
                        <img
                            :src="photo.previewUrl"
                            :alt="photo.caption || ('Selected photo ' + (index + 1))"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="flex-1 min-w-0 w-full space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs text-[#142238] truncate" x-text="photo.name"></p>
                                <p class="text-[11px] text-[#767676] tabular-nums" x-text="'Photo ' + (index + 1) + ' · ' + formatBytes(photo.size)"></p>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <button
                                    type="button"
                                    @click="movePhoto(index, -1)"
                                    :disabled="index === 0"
                                    class="px-2 py-1 rounded border border-[#C9C9BE] bg-[#FAF9F1] text-xs text-[#142238] hover:border-[#081838] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                    aria-label="Move photo earlier"
                                >Up</button>
                                <button
                                    type="button"
                                    @click="movePhoto(index, 1)"
                                    :disabled="index === photos.length - 1"
                                    class="px-2 py-1 rounded border border-[#C9C9BE] bg-[#FAF9F1] text-xs text-[#142238] hover:border-[#081838] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                    aria-label="Move photo later"
                                >Down</button>
                                <button
                                    type="button"
                                    @click="removePhoto(index)"
                                    class="px-2 py-1 rounded border border-[#C6999A] bg-[#FAF9F1] text-xs text-[#8B292B] hover:bg-[#FDF5F4] cursor-pointer"
                                >Remove</button>
                            </div>
                        </div>

                        <div>
                            <label :for="'photo_caption_' + photo.id" class="sr-only">Optional caption</label>
                            <input
                                :id="'photo_caption_' + photo.id"
                                type="text"
                                name="photo_captions[]"
                                maxlength="160"
                                x-model="photo.caption"
                                placeholder="Add a short note for the bottom of this photo (optional)"
                                class="w-full px-3 py-1.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-sm placeholder:text-[#8E8E85]"
                            >
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-ui.collapsible-panel>
