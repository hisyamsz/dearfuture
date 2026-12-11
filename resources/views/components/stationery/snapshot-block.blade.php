@props([
    'themeExpr' => "'classic-ivory'",
    'mood' => null,
    'prompt' => null,
    'answer' => null,
    'moodLabel' => 'Mood',
    'layout' => 'split',
])

<div
    class="mt-8 pt-6 border-t text-sm {{ $layout === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10 pt-7' : 'flex flex-col sm:flex-row sm:items-start justify-between gap-4' }}"
    :class="{{ $themeExpr }} === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-85'"
>
    <div>
        <span class="block text-xs uppercase tracking-[0.12em] opacity-75">Today's snapshot</span>
        @if ($mood)
            <p class="mt-1.5 {{ $layout === 'grid' ? 'text-base' : '' }}">
                {{ $moodLabel }}: <strong class="font-normal underline decoration-current/30">{{ $mood }}</strong>
            </p>
        @endif
    </div>

    @if ($answer)
        <div class="{{ $layout === 'grid' ? '' : 'max-w-sm' }}">
            @if ($prompt)
                <span class="block text-xs opacity-75">{{ $prompt }}</span>
            @endif
            <p class="mt-1.5 font-serif italic {{ $layout === 'grid' ? 'text-base' : '' }}">"{{ $answer }}"</p>
        </div>
    @endif
</div>
