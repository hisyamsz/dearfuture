@props([
    'title',
    'subtitle' => null,
    'subtitleExpr' => null,
    'openExpr',
    'actionClosed' => 'Add',
    'actionOpen' => 'Hide',
])

<div class="rounded-lg border border-[#D8D7CD] bg-[#FAF9F1]/80">
    <button
        type="button"
        @click="{{ $openExpr }} = !{{ $openExpr }}"
        :aria-expanded="{{ $openExpr }}"
        class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer"
    >
        <div>
            <span class="font-serif text-lg text-[#0B192F]">{{ $title }}</span>
            @if ($subtitleExpr)
                <span class="ml-2 text-xs text-[#767676]" x-text="{{ $subtitleExpr }}"></span>
            @elseif ($subtitle)
                <span class="ml-2 text-xs text-[#767676]">{{ $subtitle }}</span>
            @endif
        </div>
        <span
            class="text-sm text-[#5A5E66]"
            x-text="{{ $openExpr }} ? @js($actionOpen) : @js($actionClosed)"
        ></span>
    </button>

    <div x-show="{{ $openExpr }}" x-cloak class="px-5 pb-5 border-t border-[#E6E5DC] pt-4">
        {{ $slot }}
    </div>
</div>
