@props([
    'openExpr' => 'confirmDelete',
    'triggerLabel' => 'Delete this letter forever',
    'confirmPrompt' => 'Remove permanently?',
    'confirmLabel' => 'Yes, delete forever',
    'cancelLabel' => 'Keep it',
    'action' => null,
    'confirmClick' => null,
    'size' => 'sm',
])

<div>
    <div x-show="!{{ $openExpr }}">
        <x-ui.button
            type="button"
            variant="danger"
            :size="$size"
            @click="{{ $openExpr }} = true"
        >{{ $triggerLabel }}</x-ui.button>
    </div>

    @if ($action)
        <form
            x-show="{{ $openExpr }}"
            x-cloak
            method="POST"
            action="{{ $action }}"
            class="flex flex-wrap items-center gap-3"
        >
            @csrf
            <x-ui.button type="submit" variant="danger-solid" :size="$size">
                {{ $confirmLabel }}
            </x-ui.button>
            <x-ui.button type="button" variant="muted" :size="$size" @click="{{ $openExpr }} = false">
                {{ $cancelLabel }}
            </x-ui.button>
        </form>
    @else
        <div x-show="{{ $openExpr }}" x-cloak class="flex flex-wrap items-center gap-2">
            @if ($confirmPrompt)
                <span class="text-xs text-[#8B292B]">{{ $confirmPrompt }}</span>
            @endif
            <x-ui.button type="button" variant="danger-solid" size="xs" @click="{{ $confirmClick }}">
                {{ $confirmLabel }}
            </x-ui.button>
            <x-ui.button type="button" variant="muted" size="xs" @click="{{ $openExpr }} = false">
                {{ $cancelLabel }}
            </x-ui.button>
        </div>
    @endif
</div>
