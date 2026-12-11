@props([
    'model' => 'activeTheme',
    'variant' => 'tabs',
    'themes' => null,
    'ariaLabel' => 'Paper styles',
])

@php
    $themeOptions = $themes ?? \App\Enums\PaperTheme::options();
@endphp

@if ($variant === 'swatches')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" role="radiogroup" aria-label="{{ $ariaLabel }}">
        @foreach ($themeOptions as $item)
            <button
                type="button"
                role="radio"
                :aria-checked="{{ $model }} === '{{ $item['id'] }}'"
                @click="{{ $model }} = '{{ $item['id'] }}'"
                :style="'background:{{ $item['bg'] }}; color:{{ $item['fg'] }}; border-color:' + ({{ $model }} === '{{ $item['id'] }}' ? '#081838' : '{{ $item['border'] }}')"
                :class="{{ $model }} === '{{ $item['id'] }}' ? 'ring-2 ring-[#081838] ring-offset-2 ring-offset-[#FAF9F1]' : ''"
                class="rounded-md border p-3.5 text-center transition-all cursor-pointer"
            >
                <span class="block font-serif text-base">{{ $item['label'] }}</span>
            </button>
        @endforeach
    </div>
@else
    <div {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }} role="tablist" aria-label="{{ $ariaLabel }}">
        @foreach ($themeOptions as $item)
            <button
                type="button"
                role="tab"
                :aria-selected="{{ $model }} === '{{ $item['id'] }}'"
                @click="{{ $model }} = '{{ $item['id'] }}'"
                :class="{{ $model }} === '{{ $item['id'] }}'
                    ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]'
                    : 'bg-[#FAF9F1] text-[#353C46] border-[#D0CFC4] hover:border-[#7B838E]'"
                class="px-3.5 py-2 rounded-md text-sm border transition-colors cursor-pointer"
            >{{ $item['label'] }}</button>
        @endforeach
    </div>
@endif
