@props([
    'themeExpr' => "'classic-ivory'",
    'mood' => null,
    'prompt' => null,
    'answer' => null,
    'moodExpr' => null,
    'promptExpr' => null,
    'answerExpr' => null,
    'moodLabel' => 'Mood',
    'layout' => 'split',
])

<div
    @if ($moodExpr || $answerExpr)
        x-show="({{ $moodExpr ?? 'false' }}) || ({{ $answerExpr ?? 'false' }})"
        x-cloak
    @endif
    class="mt-8 pt-6 border-t text-sm {{ $layout === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10 pt-7' : 'flex flex-col sm:flex-row sm:items-start justify-between gap-4' }}"
    :class="{{ $themeExpr }} === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-85'"
>
    <div @if ($moodExpr) x-show="{{ $moodExpr }}" @endif>
        <span class="block text-xs uppercase tracking-[0.12em] opacity-75">Today's snapshot</span>
        @if ($moodExpr)
            <p class="mt-1.5 {{ $layout === 'grid' ? 'text-base' : '' }}">
                {{ $moodLabel }}: <strong class="font-normal underline decoration-current/30" x-text="{{ $moodExpr }}"></strong>
            </p>
        @elseif ($mood)
            <p class="mt-1.5 {{ $layout === 'grid' ? 'text-base' : '' }}">
                {{ $moodLabel }}: <strong class="font-normal underline decoration-current/30">{{ $mood }}</strong>
            </p>
        @endif
    </div>

    @if ($answerExpr)
        <div x-show="{{ $answerExpr }}" class="{{ $layout === 'grid' ? '' : 'max-w-sm' }}">
            @if ($promptExpr)
                <span class="block text-xs opacity-75" x-text="{{ $promptExpr }}"></span>
            @endif
            <p class="mt-1.5 font-serif italic {{ $layout === 'grid' ? 'text-base' : '' }}" x-text="{{ $answerExpr }}"></p>
        </div>
    @elseif ($answer)
        <div class="{{ $layout === 'grid' ? '' : 'max-w-sm' }}">
            @if ($prompt)
                <span class="block text-xs opacity-75">{{ $prompt }}</span>
            @endif
            <p class="mt-1.5 font-serif italic {{ $layout === 'grid' ? 'text-base' : '' }}">"{{ $answer }}"</p>
        </div>
    @endif
</div>
