@props([
    'themes',
    'showThemeSwitcher' => true,
])

<div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
    @if ($showThemeSwitcher)
        <x-stationery.theme-selector
            model="paperTheme"
            variant="tabs"
            :themes="$themes"
            aria-label="Preview paper theme"
        />
    @else
        <div></div>
    @endif

    <div class="relative" @click.outside="exportMenuOpen = false" @keydown.escape.window="exportMenuOpen = false">
        <x-ui.button
            type="button"
            variant="secondary"
            size="sm"
            x-bind:disabled="exportingImage"
            x-bind:aria-expanded="exportMenuOpen"
            aria-haspopup="menu"
            @click="exportMenuOpen = !exportMenuOpen"
        >
            <span x-text="exportingImage ? 'Preparing image...' : 'Save as image'">Save as image</span>
        </x-ui.button>

        <div
            x-show="exportMenuOpen"
            x-cloak
            role="menu"
            aria-label="Choose image format"
            class="absolute right-0 mt-2 w-48 rounded-lg bg-[#FAF9F1] border border-[#C9C9BE] p-1.5 z-40"
        >
            <button
                type="button"
                role="menuitem"
                @click="downloadLetterImage('png')"
                class="w-full text-left px-3 py-2 rounded-md text-sm text-[#142238] hover:bg-[#EFECE0] transition-colors flex items-center justify-between cursor-pointer"
            >
                <span>Save as PNG</span>
                <span class="text-[11px] text-[#767676]">Crisp</span>
            </button>
            <button
                type="button"
                role="menuitem"
                @click="downloadLetterImage('jpg')"
                class="w-full text-left px-3 py-2 rounded-md text-sm text-[#142238] hover:bg-[#EFECE0] transition-colors flex items-center justify-between cursor-pointer"
            >
                <span>Save as JPG</span>
                <span class="text-[11px] text-[#767676]">Shareable</span>
            </button>
            <button
                type="button"
                role="menuitem"
                @click="downloadLetterImage('webp')"
                class="w-full text-left px-3 py-2 rounded-md text-sm text-[#142238] hover:bg-[#EFECE0] transition-colors flex items-center justify-between cursor-pointer"
            >
                <span>Save as WebP</span>
                <span class="text-[11px] text-[#767676]">Compact</span>
            </button>
        </div>

        <p
            x-show="exportError"
            x-cloak
            x-text="exportError"
            role="alert"
            class="mt-1.5 text-xs text-[#8B292B] text-right"
        ></p>
    </div>
</div>
