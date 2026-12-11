@props([
    'letter',
    'paperTheme',
])

<dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 border-t border-b border-[#E2E1D8] text-sm">
    <div>
        <dt class="text-[#767676]">Scheduled delivery</dt>
        <dd class="mt-1 text-[#0B192F] font-medium tabular-nums">
            @if (($letter['schedule_mode'] ?? 'exact') === 'surprise')
                {{ $letter['surprise_window'] }} (exact day hidden)
            @else
                {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
            @endif
        </dd>
    </div>
    <div>
        <dt class="text-[#767676]">Paper style</dt>
        <dd class="mt-1 text-[#0B192F] font-medium">{{ $paperTheme->label() }}</dd>
    </div>
</dl>
