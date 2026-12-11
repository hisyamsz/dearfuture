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

    <x-ui.button type="button" variant="secondary" size="sm" @click="window.print()">
        Print or Save as PDF
    </x-ui.button>
</div>
