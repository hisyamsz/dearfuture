@props([
    'model' => 'mood',
    'moods' => null,
])

@php
    $moodOptions = $moods ?? \App\Enums\LetterMood::labels();
@endphp

<div class="flex flex-wrap gap-2" role="group" aria-label="Mood choices">
    @foreach ($moodOptions as $moodOption)
        <button
            type="button"
            @click="{{ $model }} = ({{ $model }} === @js($moodOption) ? '' : @js($moodOption))"
            :aria-pressed="{{ $model }} === @js($moodOption)"
            :class="{{ $model }} === @js($moodOption)
                ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]'
                : 'bg-[#F4F3E7] text-[#3B3F46] border-[#C9C9BE] hover:border-[#081838]'"
            class="px-3.5 py-1.5 rounded-full text-sm border transition-colors cursor-pointer"
        >{{ $moodOption }}</button>
    @endforeach
</div>
